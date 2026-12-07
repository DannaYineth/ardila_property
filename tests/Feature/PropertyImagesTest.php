<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\NegotiationStatusSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyImagesTest extends TestCase
{
    use RefreshDatabase;

    private User $analyst;

    private Property $property;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, NegotiationStatusSeeder::class]);
        Storage::fake('local');
        $this->analyst = User::factory()->create(['role_id' => Role::where('slug', 'analyst')->firstOrFail()->id, 'is_active' => true]);
        $this->property = Property::factory()->create(['created_by' => $this->analyst->id, 'assigned_user_id' => $this->analyst->id]);
    }

    public function test_upload_is_private_audited_and_assigns_one_cover_then_supports_cover_order_and_deletion(): void
    {
        $this->actingAs($this->analyst)->postJson(route('properties.images.store', $this->property), $this->payload(2))->assertCreated();
        $images = $this->property->images()->get();
        $first = $images[0];
        $second = $images[1];
        $this->assertTrue($first->is_cover);
        $this->assertFalse($second->is_cover);
        $this->assertSame(2, $first->width);
        $this->assertTrue($first->is_illustrative);
        $this->assertNotNull($first->rights_confirmed_at);
        $this->assertStringNotContainsString('private-original', $first->path);
        Storage::disk('local')->assertExists($first->path);
        $this->assertSame(2, AuditLog::where('action', 'property.image_uploaded')->count());
        $this->get(route('properties.images.show', [$this->property, $first]))->assertOk()
            ->assertHeader('Content-Type', 'image/webp')->assertHeader('Cache-Control', 'no-store, private')
            ->assertStreamedContent($this->webp());

        $this->patch(route('properties.images.update', [$this->property, $second]), [
            'is_cover' => true, 'sort_order' => 7, 'alt_text' => 'Updated synthetic room',
        ])->assertRedirect();
        $this->assertSame(1, $this->property->images()->where('is_cover', true)->count());
        $this->assertTrue($second->fresh()->is_cover);
        $this->assertFalse($first->fresh()->is_cover);
        $this->assertSame(7, $second->fresh()->sort_order);
        $this->assertSame('Updated synthetic room', $second->fresh()->alt_text);
        $this->delete(route('properties.images.destroy', [$this->property, $second]))->assertRedirect();
        $this->assertDatabaseMissing('property_images', ['id' => $second->id]);
        $this->assertTrue($first->fresh()->is_cover);
        Storage::disk('local')->assertMissing($second->path);
        $this->assertDatabaseHas('audit_logs', ['action' => 'property.image_deleted', 'auditable_id' => $second->id]);
    }

    public function test_images_require_login_and_nested_property_ownership_and_update_permission(): void
    {
        $this->actingAs($this->analyst)->postJson(route('properties.images.store', $this->property), $this->payload())->assertCreated();
        $image = $this->property->images()->firstOrFail();
        $other = Property::factory()->create();
        $this->get(route('properties.images.show', [$other, $image]))->assertNotFound();
        $this->patch(route('properties.images.update', [$other, $image]), ['is_cover' => true])->assertNotFound();
        $this->delete(route('properties.images.destroy', [$other, $image]))->assertNotFound();
        $viewer = User::factory()->create(['role_id' => Role::create(['name' => 'Viewer fixture', 'slug' => 'viewer'])->id, 'is_active' => true]);
        $this->actingAs($viewer)->postJson(route('properties.images.store', $this->property), $this->payload())->assertForbidden();
        $this->patch(route('properties.images.update', [$this->property, $image]), ['is_cover' => true])->assertForbidden();
        $this->delete(route('properties.images.destroy', [$this->property, $image]))->assertForbidden();
        auth()->logout();
        $this->get(route('properties.images.show', [$this->property, $image]))->assertRedirect(route('login'));
    }

    public function test_upload_requires_rights_confirmation_source_and_alternative_text(): void
    {
        $this->actingAs($this->analyst)->postJson(route('properties.images.store', $this->property), [
            'images' => [$this->file()], 'rights_confirmed' => false, 'is_illustrative' => true,
        ])->assertUnprocessable()->assertJsonValidationErrors(['rights_confirmed', 'alt_text', 'source']);
        $this->assertDatabaseCount('property_images', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_malformed_animated_oversized_and_excess_dimension_uploads_have_no_partial_writes(): void
    {
        $wrongLength = substr_replace($this->webp(), pack('V', 1), 4, 4);
        $animated = $this->appendChunk($this->webp(), 'ANIM', str_repeat("\0", 6));
        $wide = substr_replace($this->webp(), pack('v', 2001), 26, 2);
        $inconsistentCanvas = 'RIFF'.pack('V', strlen($this->webp()) + 10).'WEBPVP8X'.pack('V', 10).str_repeat("\0", 10).substr($this->webp(), 12);
        foreach ([$wrongLength, $animated, $wide, $inconsistentCanvas, str_repeat('x', 2097153), '<svg xmlns="http://www.w3.org/2000/svg"/>'] as $bytes) {
            $payload = $this->payload();
            $payload['images'][] = $this->file($bytes);
            $this->actingAs($this->analyst)->postJson(route('properties.images.store', $this->property), $payload)->assertUnprocessable();
            $this->assertDatabaseCount('property_images', 0);
            $this->assertSame([], Storage::disk('local')->allFiles());
        }
    }

    public function test_exif_and_xmp_metadata_are_removed_before_private_storage(): void
    {
        $bytes = $this->appendChunk($this->webp(), 'EXIF', 'GPS:synthetic-private-location');
        $bytes = $this->appendChunk($bytes, 'XMP ', '<xmp>synthetic-private-identity</xmp>');
        $payload = $this->payload();
        $payload['images'] = [$this->file($bytes)];
        $this->actingAs($this->analyst)->postJson(route('properties.images.store', $this->property), $payload)->assertCreated();
        $image = $this->property->images()->firstOrFail();
        $stored = Storage::disk('local')->get($image->path);
        $this->assertSame($this->webp(), $stored);
        $this->assertSame(strlen($stored), $image->size_bytes);
    }

    public function test_property_limit_and_cover_and_order_validation_are_enforced(): void
    {
        PropertyImage::factory()->count(12)->create(['property_id' => $this->property->id, 'uploaded_by' => $this->analyst->id]);
        $image = $this->property->images()->firstOrFail();
        $image->update(['is_cover' => true]);
        $this->actingAs($this->analyst)->postJson(route('properties.images.store', $this->property), $this->payload())
            ->assertUnprocessable()->assertJsonValidationErrors('images');
        $this->patchJson(route('properties.images.update', [$this->property, $image]), ['is_cover' => false])
            ->assertUnprocessable()->assertJsonValidationErrors('is_cover');
        $this->patchJson(route('properties.images.update', [$this->property, $image]), ['sort_order' => -1])
            ->assertUnprocessable()->assertJsonValidationErrors('sort_order');
        $this->assertSame(12, $this->property->images()->count());
        $this->assertTrue($image->fresh()->is_cover);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    /** @return array{images: array<int, UploadedFile>, alt_text: string, source: string, is_illustrative: bool, rights_confirmed: bool} */
    private function payload(int $count = 1): array
    {
        return [
            'images' => array_map(fn (): UploadedFile => $this->file(), range(1, $count)),
            'alt_text' => 'Synthetic room fixture', 'source' => 'Original canvas test illustration',
            'is_illustrative' => true, 'rights_confirmed' => true,
        ];
    }

    private function file(?string $bytes = null): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('private-original-name.webp', $bytes ?? $this->webp());
    }

    private function webp(): string
    {
        return base64_decode('UklGRjYAAABXRUJQVlA4ICoAAACQAQCdASoCAAIAAUAmJZgCdLoAA5gA/vC6a/8K1zD8w9rf7UogpK2AAAA=', true);
    }

    private function appendChunk(string $bytes, string $type, string $payload): string
    {
        $bytes .= $type.pack('V', strlen($payload)).$payload.(strlen($payload) % 2 ? "\0" : '');

        return substr_replace($bytes, pack('V', strlen($bytes) - 8), 4, 4);
    }
}
