<?php

namespace Tests\Feature;

use App\Models\AiExtraction;
use App\Models\AuditLog;
use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioReportingTest extends TestCase
{
    use RefreshDatabase;

    private User $analyst;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame('ardila_property_test', config('database.connections.mysql.database'));
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        $this->analyst = User::factory()->create([
            'role_id' => Role::where('slug', 'analyst')->firstOrFail()->id,
            'is_active' => true,
        ]);
    }

    public function test_dashboard_counts_only_operational_properties_and_their_arv_as_active(): void
    {
        $this->createProperty('registrada', ['arv' => 310000]);
        $this->createProperty('en-negociacion', ['arv' => 420000]);
        $this->createProperty('cerrada', ['arv' => 900000]);
        $this->createProperty('descartada', ['arv' => 800000]);
        $this->createProperty('en-analisis', ['arv' => 700000])->delete();
        $archivedStatus = NegotiationStatus::create([
            'slug' => 'archivada', 'name' => 'Archivada', 'color' => '#64748B', 'sort_order' => 8, 'is_terminal' => true,
        ]);
        Property::factory()->create(['negotiation_status_id' => $archivedStatus->id, 'arv' => 600000]);

        $this->assertSame(2, Property::activePortfolio()->count());
        $this->assertSame(2, Property::withTrashed()->activePortfolio()->count());
        $this->actingAs($this->analyst)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('totalProperties', 6)
            ->assertViewHas('activeProperties', 2)
            ->assertViewHas('closedProperties', 1)
            ->assertViewHas('discardedProperties', 1)
            ->assertViewHas('archivedProperties', 2)
            ->assertViewHas('negotiatingCount', 1)
            ->assertViewHas('totalArv', 730000.0);
    }

    public function test_price_difference_uses_listing_price_and_ignores_offer_without_claiming_roi(): void
    {
        $property = $this->createProperty('registrada', ['listing_price' => 300000, 'offer_price' => 100000, 'arv' => 400000]);
        $this->assertSame(100000.0, $property->arv_listing_difference);
        $this->assertSame(33.33, $property->arv_listing_difference_pct);
        $property->offer_price = null;
        $this->assertSame(33.33, $property->arv_listing_difference_pct);
        $property->arv = 270000;
        $this->assertSame(-10.0, $property->arv_listing_difference_pct);
        $property->arv = 0;
        $this->assertSame(-100.0, $property->arv_listing_difference_pct);
        $property->listing_price = 0;
        $this->assertNull($property->arv_listing_difference_pct);
        $property->arv = null;
        $this->assertNull($property->arv_listing_difference);
        $this->assertNull($property->arv_listing_difference_pct);
    }

    public function test_dashboard_separates_real_latency_providers_and_review_states_from_simulations(): void
    {
        $this->createExtraction(['provider' => 'gemini', 'is_simulated' => false, 'status' => 'confirmed', 'latency_ms' => 2000]);
        $this->createExtraction(['provider' => 'openai', 'is_simulated' => false, 'status' => 'pending_review', 'latency_ms' => 4000]);
        $this->createExtraction(['is_simulated' => true, 'status' => 'confirmed', 'latency_ms' => 2]);
        $this->createExtraction(['is_simulated' => true, 'status' => 'discarded', 'latency_ms' => 4]);
        $historicalExtraction = AiExtraction::where('provider', 'gemini')->firstOrFail();
        $historicalEvent = AuditLog::create([
            'action' => 'ai.confirmed', 'auditable_type' => 'AiExtraction', 'auditable_id' => $historicalExtraction->id,
            'user_id' => $this->analyst->id, 'created_at' => now(),
        ]);

        $this->actingAs($this->analyst)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('aiTotal', 4)
            ->assertViewHas('aiRealTotal', 2)
            ->assertViewHas('aiSimulatedTotal', 2)
            ->assertViewHas('aiRealConfirmed', 1)
            ->assertViewHas('aiAvgLatency', 3000)
            ->assertViewHas('aiProviders', ['gemini', 'openai'])
            ->assertViewHas('activityProviders', fn (array $providers): bool => $providers[$historicalEvent->id] === 'gemini')
            ->assertViewHas('aiChartData', fn (array $chart): bool => $chart['counts'] === [1, 1, 0, 0]);
    }

    public function test_simulated_only_data_has_no_real_latency(): void
    {
        $this->createExtraction(['latency_ms' => 5]);
        $this->actingAs($this->analyst)->get('/dashboard')->assertOk()
            ->assertViewHas('aiAvgLatency', null)
            ->assertViewHas('aiRealTotal', 0);
    }

    public function test_report_filters_apply_to_summary_tables_and_exports(): void
    {
        $included = $this->createProperty('en-analisis', ['address' => 'Included property', 'listing_price' => 200000, 'created_at' => '2026-06-15 12:00:00']);
        $excluded = $this->createProperty('cerrada', ['address' => 'Excluded property', 'listing_price' => 500000, 'created_at' => '2026-06-15 12:00:00']);
        $this->createProperty('en-analisis', ['address' => 'Earlier property', 'created_at' => '2026-05-15 12:00:00']);
        $this->createExtraction(['property_id' => $included->id, 'provider' => 'gemini', 'is_simulated' => false, 'latency_ms' => 1000, 'created_at' => '2026-06-16 12:00:00']);
        $this->createExtraction(['property_id' => $excluded->id, 'created_at' => '2026-06-16 12:00:00']);
        $this->createExtraction(['property_id' => $included->id, 'created_at' => '2026-05-16 12:00:00']);
        $query = http_build_query(['status_id' => $included->negotiation_status_id, 'date_from' => '2026-06-01', 'date_to' => '2026-06-30']);

        $this->actingAs($this->analyst)->get('/reports?'.$query)->assertOk()
            ->assertViewHas('summary', fn (array $summary): bool => $summary['total_properties'] === 1
                && $summary['active_properties'] === 1 && $summary['avg_listing_price'] === 200000.0
                && $summary['ai_total'] === 1 && $summary['ai_real'] === 1 && $summary['ai_simulated'] === 0
                && $summary['ai_real_avg_latency_ms'] === 1000)
            ->assertViewHas('properties', fn ($properties): bool => $properties->total() === 1)
            ->assertViewHas('statusDistribution', fn ($distribution): bool => $distribution->count() === 1
                && (int) $distribution[$included->negotiation_status_id] === 1)
            ->assertViewHas('extractions', fn ($extractions): bool => $extractions->total() === 1);
        $propertiesCsv = $this->get('/reports/export/properties?'.$query)->assertOk()->streamedContent();
        $this->assertStringContainsString('Included property', $propertiesCsv);
        $this->assertStringNotContainsString('Excluded property', $propertiesCsv);
        $this->assertStringNotContainsString('Earlier property', $propertiesCsv);
        $extractionsCsv = $this->get('/reports/export/ai-extractions?'.$query)->assertOk()->streamedContent();
        $this->assertStringContainsString('Included property', $extractionsCsv);
        $this->assertStringNotContainsString('Excluded property', $extractionsCsv);
    }

    public function test_portfolio_export_preserves_search_numeric_filters_and_sort_order(): void
    {
        $this->createProperty('registrada', ['address' => '200 Test Avenue', 'listing_price' => 250000, 'bedrooms' => 3]);
        $this->createProperty('registrada', ['address' => '100 Test Avenue', 'listing_price' => 230000, 'bedrooms' => 4]);
        $this->createProperty('registrada', ['address' => '500 Other Avenue', 'listing_price' => 240000, 'bedrooms' => 4]);
        $this->createProperty('registrada', ['address' => '300 Test Avenue', 'listing_price' => 90000, 'bedrooms' => 4]);
        $this->createProperty('registrada', ['address' => '400 Test Avenue', 'listing_price' => 500000, 'bedrooms' => 4]);
        $this->createProperty('registrada', ['address' => '600 Test Avenue', 'listing_price' => 260000, 'bedrooms' => 1]);
        $query = http_build_query([
            'search' => 'Test', 'min_price' => 200000, 'max_price' => 300000, 'min_bedrooms' => 3,
            'sort_by' => 'address', 'sort_dir' => 'asc',
        ]);
        $csv = $this->actingAs($this->analyst)->get('/reports/export/properties?'.$query)->assertOk()->streamedContent();
        $rows = array_map(fn (string $line): array => str_getcsv($line, ',', '"', ''), explode("\n", trim($csv)));
        $this->assertSame(['100 Test Avenue', '200 Test Avenue'], array_column(array_slice($rows, 1), 1));
    }

    public function test_report_rejects_invalid_date_ranges_and_unknown_status(): void
    {
        $this->actingAs($this->analyst)->getJson('/reports?date_from=2026-06-30&date_to=2026-06-01')
            ->assertUnprocessable()->assertJsonValidationErrors('date_to');
        $this->getJson('/reports/export/properties?status_id=99999')
            ->assertUnprocessable()->assertJsonValidationErrors('status_id');
    }

    public function test_csv_neutralizes_formula_prefixes_in_user_controlled_text(): void
    {
        $payloads = ['=1+1', '+SUM(1,2)', '-1+1', '@SUM(1,2)', "\t=1+1", '  =1+1', "\u{00a0}=1+1"];
        foreach ($payloads as $payload) {
            $this->createProperty('registrada', ['address' => $payload]);
        }
        $csv = $this->actingAs($this->analyst)->get('/reports/export/properties')->assertOk()->streamedContent();
        $rows = array_map(fn (string $line): array => str_getcsv($line, ',', '"', ''), explode("\n", trim($csv)));
        $addresses = array_column(array_slice($rows, 1), 1);
        foreach ($payloads as $payload) {
            $this->assertContains("'".$payload, $addresses);
        }
    }

    /** @param array<string, mixed> $attributes */
    private function createProperty(string $statusSlug, array $attributes = []): Property
    {
        return Property::factory()->create([
            'negotiation_status_id' => NegotiationStatus::where('slug', $statusSlug)->firstOrFail()->id,
            'created_by' => $this->analyst->id,
            'assigned_user_id' => $this->analyst->id,
            ...$attributes,
        ]);
    }

    /** @param array<string, mixed> $attributes */
    private function createExtraction(array $attributes = []): AiExtraction
    {
        return AiExtraction::forceCreate([
            'user_id' => $this->analyst->id,
            'provider' => 'simulated',
            'model' => 'test-model',
            'is_simulated' => true,
            'source_description' => 'Synthetic test listing.',
            'status' => 'pending_review',
            ...$attributes,
        ]);
    }
}
