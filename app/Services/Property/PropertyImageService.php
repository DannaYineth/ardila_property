<?php

namespace App\Services\Property;

use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use App\Services\Audit\AuditLoggerService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PropertyImageService
{
    public function __construct(
        private readonly AuditLoggerService $auditLogger,
        private readonly WebpImageSanitizer $sanitizer,
    ) {}

    /**
     * @param  array<int, UploadedFile>  $files
     * @param  array{alt_text: string, source: string, is_illustrative: bool|string|int, rights_confirmed: mixed}  $data
     */
    public function upload(Property $property, array $files, array $data, User $user): void
    {
        $prepared = array_map(fn (UploadedFile $file): array => $this->sanitizer->sanitize($file), $files);
        $written = [];
        try {
            DB::transaction(function () use ($property, $prepared, $data, $user, &$written): void {
                $locked = Property::query()->lockForUpdate()->findOrFail($property->id);
                if ($locked->images()->count() + count($prepared) > 12) {
                    throw ValidationException::withMessages(['images' => __('Cada propiedad admite un máximo de 12 imágenes.')]);
                }
                $nextOrder = (int) $locked->images()->max('sort_order') + 1;
                $hasCover = $locked->images()->where('is_cover', true)->exists();
                foreach ($prepared as $image) {
                    $path = 'property-images/'.$locked->id.'/'.Str::uuid().'.webp';
                    $written[] = $path;
                    if (! Storage::disk('local')->put($path, $image['bytes'])) {
                        throw new RuntimeException(__('No fue posible guardar las imágenes. Intenta nuevamente.'));
                    }
                    $record = $locked->images()->create([
                        'path' => $path, 'alt_text' => $data['alt_text'], 'source' => $data['source'],
                        'is_illustrative' => (bool) $data['is_illustrative'], 'is_cover' => ! $hasCover,
                        'sort_order' => $nextOrder++, 'width' => $image['width'], 'height' => $image['height'],
                        'size_bytes' => strlen($image['bytes']), 'uploaded_by' => $user->id, 'rights_confirmed_at' => now(),
                    ]);
                    $hasCover = true;
                    $this->auditLogger->log('property.image_uploaded', PropertyImage::class, $record->id,
                        newValues: $record->only(['property_id', 'alt_text', 'source', 'is_illustrative', 'is_cover', 'sort_order', 'rights_confirmed_at']), user: $user);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($written);
            throw $exception;
        }
    }

    /** @param array{is_cover?: bool|string|int, sort_order?: int|string, alt_text?: string} $data */
    public function update(Property $property, PropertyImage $image, array $data, User $user): void
    {
        DB::transaction(function () use ($property, $image, $data, $user): void {
            Property::query()->lockForUpdate()->findOrFail($property->id);
            $lockedImage = $property->images()->whereKey($image->id)->firstOrFail();
            $old = $lockedImage->only(['is_cover', 'sort_order', 'alt_text']);
            if (! empty($data['is_cover'])) {
                $property->images()->whereKeyNot($image->id)->update(['is_cover' => false]);
            } elseif (array_key_exists('is_cover', $data) && $lockedImage->is_cover) {
                throw ValidationException::withMessages(['is_cover' => __('Selecciona otra imagen como portada antes de retirar la actual.')]);
            }
            $lockedImage->update($data);
            $this->auditLogger->log('property.image_updated', PropertyImage::class, $lockedImage->id,
                oldValues: $old, newValues: $lockedImage->only(array_keys($old)), user: $user);
        });
    }

    public function delete(Property $property, PropertyImage $image, User $user): void
    {
        DB::transaction(function () use ($property, $image, $user): void {
            Property::query()->lockForUpdate()->findOrFail($property->id);
            $lockedImage = $property->images()->whereKey($image->id)->firstOrFail();
            $old = $lockedImage->only(['property_id', 'alt_text', 'source', 'is_cover']);
            $path = $lockedImage->path;
            $wasCover = $lockedImage->is_cover;
            $lockedImage->delete();
            if ($wasCover) {
                $property->images()->first()?->update(['is_cover' => true]);
            }
            $this->auditLogger->log('property.image_deleted', PropertyImage::class, $image->id, oldValues: $old, user: $user);
            DB::afterCommit(fn () => Storage::disk('local')->delete($path));
        });
    }
}
