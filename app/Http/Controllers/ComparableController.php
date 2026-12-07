<?php

namespace App\Http\Controllers;

use App\Http\Requests\Comparable\StoreComparableRequest;
use App\Models\Comparable;
use App\Models\Property;
use App\Services\Property\ComparableService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComparableController extends Controller
{
    public function __construct(
        private readonly ComparableService $comparableService,
    ) {}

    public function store(StoreComparableRequest $request, Property $property): RedirectResponse
    {
        $this->authorize('update', $property);

        $this->comparableService->create($property, $request->validated(), $request->user());

        return redirect()
            ->route('properties.show', $property)
            ->with('success', __('Propiedad comparable registrada y vinculada correctamente.'));
    }

    public function edit(Property $property, Comparable $comparable): View
    {
        $this->authorize('update', $property);
        abort_unless($comparable->property_id === $property->id, 404);

        return view('comparables.edit', compact('property', 'comparable'));
    }

    public function update(StoreComparableRequest $request, Property $property, Comparable $comparable): RedirectResponse
    {
        $this->authorize('update', $property);
        abort_unless($comparable->property_id === $property->id, 404);

        $this->comparableService->update($comparable, $request->validated(), $request->user());

        return redirect()
            ->route('properties.show', $property)
            ->with('success', __('Comparable actualizado correctamente.'));
    }

    public function destroy(Request $request, Property $property, Comparable $comparable): RedirectResponse
    {
        $this->authorize('update', $property);
        abort_unless($comparable->property_id === $property->id, 404);

        $this->comparableService->unlink($comparable, $request->user());

        return redirect()
            ->route('properties.show', $property)
            ->with('success', __('Comparable desvinculado controladamente.'));
    }
}
