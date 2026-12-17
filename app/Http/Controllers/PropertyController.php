<?php

namespace App\Http\Controllers;

use App\Exceptions\ConcurrencyConflictException;
use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\User;
use App\Services\Property\PropertyService;
use App\Support\AddressNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function __construct(
        private readonly PropertyService $propertyService,
    ) {}

    public function index(Request $request): View
    {
        $query = Property::query()
            ->with(['negotiationStatus', 'assignedUser', 'coverImage'])
            ->withCount('comparables');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('address', 'like', "%{$search}%");
            });
        }

        if ($statusId = $request->input('status_id')) {
            $query->where('negotiation_status_id', $statusId);
        }

        if ($request->filled('min_price')) {
            $query->where('listing_price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('listing_price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('min_bedrooms')) {
            $query->where('bedrooms', '>=', (int) $request->input('min_bedrooms'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $allowedSorts = ['created_at', 'listing_price', 'arv', 'offer_price', 'address'];
        $sortBy = in_array($request->input('sort_by'), $allowedSorts, true) ? $request->input('sort_by') : 'created_at';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        $properties = $query->orderBy($sortBy, $sortDir)
            ->paginate(12)
            ->withQueryString();

        $statuses = NegotiationStatus::withCount('properties')->orderBy('sort_order')->get();

        return view('properties.index', compact('properties', 'statuses', 'sortBy', 'sortDir'));
    }

    public function create(): View
    {
        $this->authorize('create', Property::class);

        $statuses = NegotiationStatus::orderBy('sort_order')->get();
        $analysts = User::where('is_active', true)->orderBy('name')->get();

        return view('properties.create', compact('statuses', 'analysts'));
    }

    /**
     * Revisa en vivo (mientras se escribe o pega la dirección) si la propiedad ya existe.
     * Incluye las archivadas. El guardado vuelve a validar, esto es solo el aviso temprano.
     */
    public function checkAddress(Request $request): JsonResponse
    {
        $this->authorize('create', Property::class);

        $validated = $request->validate([
            'address' => ['required', 'string', 'max:255'],
            'ignore_id' => ['nullable', 'integer'],
        ]);

        $key = AddressNormalizer::key($validated['address']);
        $existing = $key === ''
            ? null
            : Property::findByAddressKey($key, isset($validated['ignore_id']) ? (int) $validated['ignore_id'] : null);

        return response()->json([
            'valid' => $key !== '',
            'exists' => $existing !== null,
            'property' => $existing === null ? null : [
                'id' => $existing->id,
                'address' => $existing->address,
                'status' => $existing->negotiationStatus ? __($existing->negotiationStatus->name) : null,
                'registered_at' => $existing->created_at?->format('Y-m-d'),
                'archived' => $existing->trashed(),
                'url' => $existing->trashed() ? null : route('properties.show', $existing),
            ],
        ]);
    }

    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $this->authorize('create', Property::class);

        $property = $this->propertyService->create(
            data: $request->validated(),
            user: $request->user(),
            aiExtractionId: $request->integer('ai_extraction_id') ?: null,
        );

        return redirect()
            ->route('properties.show', $property)
            ->with('success', __('Propiedad registrada correctamente.'));
    }

    public function show(Property $property): View
    {
        $this->authorize('view', $property);

        $property->load([
            'negotiationStatus',
            'assignedUser',
            'creator',
            'updater',
            'comparables' => fn ($q) => $q->latest(),
            'statusHistories.previousStatus',
            'statusHistories.newStatus',
            'statusHistories.changer',
            'aiExtractions.user',
            'images',
            'coverImage',
            'rentProfile.units',
        ]);

        $statuses = NegotiationStatus::orderBy('sort_order')->get();

        $avgComparablePrice = $property->comparables->count() > 0
            ? round((float) $property->comparables->avg('sale_price'), 2)
            : null;

        return view('properties.show', compact('property', 'statuses', 'avgComparablePrice'));
    }

    public function edit(Property $property): View
    {
        $this->authorize('update', $property);

        $property->load('rentProfile.units')->loadCount('comparables');

        $statuses = NegotiationStatus::orderBy('sort_order')->get();
        $analysts = User::where('is_active', true)->orderBy('name')->get();

        return view('properties.edit', compact('property', 'statuses', 'analysts'));
    }

    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        $this->authorize('update', $property);

        try {
            $this->propertyService->update(
                property: $property,
                data: $request->validated(),
                expectedVersion: $request->integer('version'),
                user: $request->user(),
                statusChangeNote: $request->input('status_change_note'),
            );

            return redirect()
                ->route('properties.show', $property)
                ->with('success', __('Propiedad actualizada correctamente.'));
        } catch (ConcurrencyConflictException $e) {
            return back()
                ->withInput()
                ->withErrors(['version' => $e->getMessage()." (Versión actual en servidor: v{$e->currentVersion})"]);
        }
    }

    public function updateStatus(Request $request, Property $property): RedirectResponse
    {
        $this->authorize('update', $property);

        $validated = $request->validate([
            'negotiation_status_id' => ['required', 'integer', 'exists:negotiation_statuses,id'],
            'version' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->propertyService->changeStatus(
                property: $property,
                newStatusId: (int) $validated['negotiation_status_id'],
                expectedVersion: (int) $validated['version'],
                user: $request->user(),
                notes: $validated['notes'] ?? null,
            );

            return redirect()
                ->route('properties.show', $property)
                ->with('success', __('Estado de negociación actualizado y registrado en el historial.'));
        } catch (ConcurrencyConflictException $e) {
            return back()->withErrors(['version' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $this->authorize('delete', $property);

        $this->propertyService->archive($property, $request->user());

        return redirect()
            ->route('properties.index')
            ->with('success', __('Propiedad archivada correctamente (eliminación lógica).'));
    }
}
