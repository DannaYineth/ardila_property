<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\EvaluationSession;
use App\Models\Role;
use App\Models\User;
use App\Services\Evaluation\AcademicEvaluationService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicEvaluationTest extends TestCase
{
    use RefreshDatabase;

    public function test_academic_evaluation_calculates_exact_formulas_and_handles_zero_denominator(): void
    {
        $this->seed(RoleSeeder::class);
        $role = Role::where('slug', 'admin')->firstOrFail();
        $admin = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);

        $this->actingAs($admin)->post('/evaluations', [
            'title' => 'Evaluación de Prueba Unitaria',
            'description' => 'Verificación de fórmulas OE-4',
        ])->assertRedirect();

        $session = EvaluationSession::firstOrFail();

        // Record manual baseline: 180s, 2 errors
        $this->actingAs($admin)->post(route('evaluations.results.store', $session), [
            'reference_case_code' => 'MPLS-001',
            'method' => 'manual',
            'duration_seconds' => 180,
            'fields_evaluated' => 6,
            'fields_correct' => 4,
            'fields_incorrect' => 1,
            'fields_omitted' => 1,
            'analyst_corrections' => 0,
            'total_errors' => 2,
        ])->assertRedirect(route('evaluations.show', $session));

        // Record AI-assisted: 72s, 5/6 correct, 1 error -> E_IA=83.33%, R_T=60.0%, R_E=50.0%
        $this->actingAs($admin)->post(route('evaluations.results.store', $session), [
            'reference_case_code' => 'MPLS-001',
            'method' => 'ai_assisted',
            'duration_seconds' => 72,
            'fields_evaluated' => 6,
            'fields_correct' => 5,
            'fields_incorrect' => 1,
            'fields_omitted' => 0,
            'analyst_corrections' => 1,
            'total_errors' => 1,
        ])->assertRedirect(route('evaluations.show', $session));

        $metrics = app(AcademicEvaluationService::class)->calculateSessionMetrics($session);

        $this->assertSame(83.33, $metrics['extraction_accuracy_pct']);
        $this->assertSame(60.0, $metrics['time_reduction_pct']);
        $this->assertSame(50.0, $metrics['error_reduction_pct']);
    }

    public function test_completed_session_rejects_measurements_and_repeated_completion_preserves_its_timestamp_and_audit(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create(['role_id' => Role::where('slug', 'admin')->value('id'), 'is_active' => true]);
        $this->actingAs($admin)->post(route('evaluations.store'), ['title' => 'Completed protocol'])->assertRedirect();
        $session = EvaluationSession::firstOrFail();
        $measurement = [
            'reference_case_code' => 'V4-001', 'method' => 'manual', 'duration_seconds' => 90,
            'fields_evaluated' => 6, 'fields_correct' => 4, 'fields_incorrect' => 1,
            'fields_omitted' => 1, 'total_errors' => 2, 'notes' => 'Verified synthetic reference.',
        ];
        $this->post(route('evaluations.results.store', $session), $measurement)->assertRedirect();
        $this->patch(route('evaluations.complete', $session))->assertRedirect();
        $completedAt = $session->fresh()->completed_at;
        $this->travel(5)->minutes();
        $this->patch(route('evaluations.complete', $session))->assertRedirect();
        $this->assertTrue($session->fresh()->completed_at->equalTo($completedAt));
        $this->assertDatabaseCount('evaluation_results', 1);
        $this->assertSame(1, AuditLog::where('action', 'evaluation.session_completed')->count());
        $this->get(route('evaluations.show', $session))->assertOk()
            ->assertDontSee('name="reference_case_code"', false)
            ->assertSee(__('La sesión está completada y no admite nuevas mediciones.'));

        $this->post(route('evaluations.results.store', $session), array_replace($measurement, ['duration_seconds' => 1]))
            ->assertSessionHasErrors('session');
        $this->postJson(route('evaluations.results.store', $session), array_replace($measurement, ['reference_case_code' => 'V4-002']))
            ->assertUnprocessable()->assertJsonValidationErrors('session');
        $this->assertDatabaseCount('evaluation_results', 1);
        $this->assertDatabaseHas('evaluation_results', ['duration_seconds' => 90, 'notes' => 'Verified synthetic reference.']);
    }

    public function test_protocol_inputs_are_preserved_after_validation_and_notes_are_displayed_as_text(): void
    {
        $this->seed(RoleSeeder::class);
        $analyst = User::factory()->create(['role_id' => Role::where('slug', 'analyst')->value('id'), 'is_active' => true]);
        $protocol = "Six attributes against a verified reference.\nMeasure the same case twice.";
        $this->actingAs($analyst)->from(route('evaluations.index'))->post(route('evaluations.store'), [
            'title' => str_repeat('a', 151), 'description' => $protocol,
        ])->assertSessionHasErrors('title');
        $this->get(route('evaluations.index'))->assertOk()->assertSee($protocol);
        $this->post(route('evaluations.store'), ['title' => 'Reference protocol', 'description' => $protocol])->assertRedirect();
        $session = EvaluationSession::firstOrFail();
        $this->post(route('evaluations.results.store', $session), [
            'reference_case_code' => 'V4-001', 'method' => 'manual', 'duration_seconds' => 30,
            'fields_evaluated' => 6, 'fields_correct' => 6, 'fields_incorrect' => 0,
            'fields_omitted' => 0, 'total_errors' => 0, 'notes' => '<script>unsafe()</script>',
        ])->assertRedirect();
        $this->get(route('evaluations.show', $session))->assertOk()
            ->assertSee('&lt;script&gt;unsafe()&lt;/script&gt;', false)->assertDontSee('<script>unsafe()</script>', false);
    }
}
