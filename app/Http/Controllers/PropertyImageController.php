<?php

namespace App\Http\Controllers;

use App\Http\Requests\Property\StorePropertyImagesRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Services\Property\PropertyImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PropertyImageController extends Controller
{
    public function __construct(private readonly PropertyImageService $imageService) {}

    public function store(StorePropertyImagesRequest $request, Property $property): JsonResponse|RedirectResponse
    {
        $this->imageService->upload($property, $request->file('images'), $request->validated(), $request->user());

        return $request->expectsJson()
            ? response()->json(['message' => __('Imágenes guardadas correctamente.')], 201)
            : redirect()->route('properties.show', $property)->with('success', __('Imágenes guardadas correctamente.'));
    }

    public function show(Property $property, PropertyImage $image): StreamedResponse
    {
        $this->authorize('view', $property);
        abort_unless($image->property_id === $property->id, 404);
        abort_unless(Storage::disk('local')->exists($image->path), 404);

        return Storage::disk('local')->response($image->path, 'property-image.webp', [
            'Content-Type' => 'image/webp', 'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff', 'Content-Security-Policy' => "default-src 'none'; sandbox",
        ]);
    }

    public function update(Request $request, Property $property, PropertyImage $image): RedirectResponse
    {
        $this->authorize('update', $property);
        abort_unless($image->property_id === $property->id, 404);
        $data = $request->validate([
            'is_cover' => ['sometimes', 'boolean'], 'sort_order' => ['sometimes', 'integer', 'min:0', 'max:9999'],
            'alt_text' => ['sometimes', 'required', 'string', 'max:255'],
        ]);
        $this->imageService->update($property, $image, $data, $request->user());

        return redirect()->route('properties.show', $property)->with('success', __('Imagen actualizada correctamente.'));
    }

    public function destroy(Request $request, Property $property, PropertyImage $image): RedirectResponse
    {
        $this->authorize('update', $property);
        abort_unless($image->property_id === $property->id, 404);
        $this->imageService->delete($property, $image, $request->user());

        return redirect()->route('properties.show', $property)->with('success', __('Imagen eliminada correctamente.'));
    }
}
