<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TranslationsV3Test extends TestCase
{
    use RefreshDatabase;

    public function test_both_catalogues_cover_the_same_keys_and_all_explicit_application_messages(): void
    {
        $english = json_decode(File::get(lang_path('en.json')), true, flags: JSON_THROW_ON_ERROR);
        $spanish = json_decode(File::get(lang_path('es.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertEqualsCanonicalizing(array_keys($english), array_keys($spanish));

        foreach ([resource_path('views'), app_path()] as $directory) {
            foreach (File::allFiles($directory) as $file) {
                if (str_contains($file->getPathname(), 'design-proposals') || $file->getFilename() === 'welcome.blade.php') {
                    continue;
                }
                preg_match_all("/__\\('([^']+)'/u", $file->getContents(), $matches);
                foreach ($matches[1] as $key) {
                    if (str_contains($key, '.')) {
                        $this->assertTrue(app('translator')->hasForLocale($key, 'es'), 'Missing Spanish translation: '.$key);
                        $this->assertTrue(app('translator')->hasForLocale($key, 'en'), 'Missing English translation: '.$key);

                        continue;
                    }
                    $this->assertArrayHasKey($key, $english, 'Missing translation: '.$key.' in '.$file->getRelativePathname());
                    $this->assertNotSame('', $english[$key]);
                }
            }
        }

        foreach (AuditLog::ACTION_LABELS as $label) {
            $this->assertArrayHasKey($label, $english);
        }
    }

    public function test_english_is_rendered_on_login_and_core_administrator_screens(): void
    {
        $this->withSession(['locale' => 'en'])->get(route('login'))->assertOk()->assertSee('Sign in')->assertSee('Email address');
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        $admin = User::factory()->create(['role_id' => Role::where('slug', 'admin')->value('id'), 'is_active' => true, 'locale' => 'en']);
        $this->actingAs($admin)->withSession(['locale' => 'en']);

        foreach (['dashboard' => 'Analyst estimates. This is not an AI valuation.', 'reports.index' => 'Operational reports', 'users.index' => 'Users and permissions', 'audit.index' => 'Audit trail'] as $route => $text) {
            $this->get(route($route))->assertOk()->assertSee($text);
        }
    }

    public function test_internal_statuses_and_audit_codes_are_localized_without_modifying_their_values(): void
    {
        $event = new AuditLog(['action' => 'auth.login']);
        app()->setLocale('en');
        $this->assertSame('Signed in', $event->action_label);
        $this->assertSame('In progress', __('in_progress'));
        $this->assertSame('Pending review', __('pending_review'));
        $this->assertSame('Confirmed', __('confirmed'));
        $this->assertSame('Failed', __('failed'));
        $this->assertSame('Discarded', __('discarded'));
        $this->assertSame('Simulated', __('SIMULATED'));
        app()->setLocale('es');
        $this->assertSame('Inicio de sesión', $event->action_label);
        $this->assertSame('En curso', __('in_progress'));
        $this->assertSame('Pendiente de revisión', __('pending_review'));
        $this->assertSame('auth.login', $event->action);
    }

    public function test_audit_resource_labels_support_historical_and_fully_qualified_types(): void
    {
        app()->setLocale('en');
        foreach ([Property::class, 'Property'] as $type) {
            $event = new AuditLog(['auditable_type' => $type]);
            $this->assertSame('Property', $event->resource_label);
            $this->assertSame($type, $event->auditable_type);
        }
        app()->setLocale('es');
        $this->assertSame('Propiedad', (new AuditLog(['auditable_type' => Property::class]))->resource_label);
        $this->assertSame('Extracción IA', (new AuditLog(['auditable_type' => 'AiExtraction']))->resource_label);
    }

    public function test_pagination_navigation_and_summary_are_rendered_in_spanish(): void
    {
        app()->setLocale('es');
        $paginator = new LengthAwarePaginator(collect(range(1, 12)), 25, 12, 1, ['path' => '/properties']);
        $html = $paginator->links('pagination::tailwind')->toHtml();

        $this->assertStringContainsString('Navegación de paginación', $html);
        $this->assertStringContainsString('Mostrando', $html);
        $this->assertStringContainsString('resultados', $html);
        $this->assertStringContainsString('Anterior', $html);
        $this->assertStringContainsString('Siguiente', $html);
        $this->assertStringContainsString('Ir a la página 2', $html);
        $this->assertStringNotContainsString('pagination.previous', $html);
        $this->assertStringNotContainsString('pagination.next', $html);
    }
}
