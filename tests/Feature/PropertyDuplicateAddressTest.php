<?php

namespace Tests\Feature;

use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PropertyDuplicateAddressTest extends TestCase
{
    use RefreshDatabase;

    private const ZILLOW_ADDRESS = '1068 Chatsworth St N, Saint Paul, MN 55103';

    private User $analyst;

    private NegotiationStatus $status;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        $role = Role::where('slug', 'analyst')->firstOrFail();
        $this->analyst = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
        $this->status = NegotiationStatus::where('slug', 'registrada')->firstOrFail();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'address' => self::ZILLOW_ADDRESS,
            'listing_price' => '150000.00',
            'area_unit' => 'sqft',
            'negotiation_status_id' => $this->status->id,
        ], $overrides);
    }

    private function registered(string $address = self::ZILLOW_ADDRESS): Property
    {
        return Property::factory()->create([
            'address' => $address,
            'negotiation_status_id' => $this->status->id,
            'created_by' => $this->analyst->id,
            'assigned_user_id' => $this->analyst->id,
        ]);
    }

    public function test_location_columns_were_removed_from_properties(): void
    {
        foreach (['city', 'state', 'zip_code'] as $column) {
            $this->assertFalse(Schema::hasColumn('properties', $column), $column);
        }
        $this->assertTrue(Schema::hasColumn('properties', 'address_key'));
    }

    public function test_zillow_address_is_saved_as_pasted(): void
    {
        $this->actingAs($this->analyst)->post('/properties', $this->payload())->assertRedirect();

        $property = Property::firstOrFail();
        $this->assertSame(self::ZILLOW_ADDRESS, $property->address);
        $this->assertSame('1068 chatsworth st n', $property->address_key);
    }

    public function test_check_endpoint_reports_a_duplicate_even_with_another_format(): void
    {
        $existing = $this->registered();

        $this->actingAs($this->analyst)
            ->getJson(route('properties.check-address', ['address' => '1068 Chatsworth Street North, St. Paul, MN 55103']))
            ->assertOk()
            ->assertJsonPath('exists', true)
            ->assertJsonPath('property.id', $existing->id)
            ->assertJsonPath('property.archived', false);
    }

    public function test_check_endpoint_reports_an_available_address(): void
    {
        $this->registered();

        $this->actingAs($this->analyst)
            ->getJson(route('properties.check-address', ['address' => '2814 Lyndale Ave S, Minneapolis, MN 55408']))
            ->assertOk()
            ->assertJsonPath('exists', false)
            ->assertJsonPath('property', null);
    }

    public function test_store_rejects_a_duplicate_address_in_any_format(): void
    {
        $this->registered();

        $this->actingAs($this->analyst)
            ->from(route('properties.create'))
            ->post('/properties', $this->payload(['address' => '1068 CHATSWORTH STREET NORTH, St. Paul, MN']))
            ->assertRedirect(route('properties.create'))
            ->assertSessionHasErrors('address');

        $this->assertSame(1, Property::withTrashed()->count());
    }

    public function test_archived_property_still_blocks_the_same_address(): void
    {
        $existing = $this->registered();
        $existing->delete();

        $this->actingAs($this->analyst)
            ->getJson(route('properties.check-address', ['address' => self::ZILLOW_ADDRESS]))
            ->assertOk()
            ->assertJsonPath('exists', true)
            ->assertJsonPath('property.archived', true)
            ->assertJsonPath('property.url', null);

        $this->actingAs($this->analyst)->post('/properties', $this->payload())->assertSessionHasErrors('address');
        $this->assertSame(1, Property::withTrashed()->count());
    }

    public function test_update_keeps_own_address_but_cannot_take_another_propertys_address(): void
    {
        $first = $this->registered();
        $second = $this->registered('2814 Lyndale Ave S, Minneapolis, MN 55408');

        $this->actingAs($this->analyst)->put(route('properties.update', $first), $this->payload([
            'version' => $first->version,
            'listing_price' => '160000.00',
        ]))->assertRedirect(route('properties.show', $first));

        $this->actingAs($this->analyst)
            ->from(route('properties.edit', $second))
            ->put(route('properties.update', $second), $this->payload(['version' => $second->version]))
            ->assertSessionHasErrors('address');

        $this->assertSame('2814 Lyndale Ave S, Minneapolis, MN 55408', $second->fresh()->address);
    }
}
