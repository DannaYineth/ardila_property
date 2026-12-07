<?php

namespace App\Http\Controllers;

use App\Models\AiExtraction;
use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Services\Audit\AuditLoggerService;
use App\Services\Reports\ReportExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportExportService $exportService,
        private readonly AuditLoggerService $auditLogger,
    ) {}

    public function index(Request $request): View
    {
        $statuses = NegotiationStatus::orderBy('sort_order')->get();
        $filters = $this->validatedFilters($request);
        $propertiesQuery = $this->propertiesQuery($filters);
        $extractionsQuery = $this->extractionsQuery($filters);
        $properties = (clone $propertiesQuery)->latest()->paginate(15, ['*'], 'prop_page')->withQueryString();
        $extractions = (clone $extractionsQuery)->latest()
            ->paginate(15, ['*'], 'ai_page')
            ->withQueryString();
        $realLatency = (clone $extractionsQuery)->where('is_simulated', false)->whereNotNull('latency_ms')->avg('latency_ms');
        $statusDistribution = (clone $propertiesQuery)->reorder()
            ->select('negotiation_status_id')->selectRaw('COUNT(*) as property_count')
            ->groupBy('negotiation_status_id')->pluck('property_count', 'negotiation_status_id');

        $summary = [
            'total_properties' => (clone $propertiesQuery)->count(),
            'active_properties' => (clone $propertiesQuery)->activePortfolio()->count(),
            'avg_listing_price' => round((float) ((clone $propertiesQuery)->avg('listing_price') ?? 0), 2),
            'avg_arv' => round((float) ((clone $propertiesQuery)->whereNotNull('arv')->avg('arv') ?? 0), 2),
            'ai_total' => (clone $extractionsQuery)->count(),
            'ai_confirmed' => (clone $extractionsQuery)->where('status', 'confirmed')->count(),
            'ai_failed' => (clone $extractionsQuery)->where('status', 'failed')->count(),
            'ai_simulated' => (clone $extractionsQuery)->where('is_simulated', true)->count(),
            'ai_real' => (clone $extractionsQuery)->where('is_simulated', false)->count(),
            'ai_pending' => (clone $extractionsQuery)->where('status', 'pending_review')->count(),
            'ai_discarded' => (clone $extractionsQuery)->where('status', 'discarded')->count(),
            'ai_real_confirmed' => (clone $extractionsQuery)->where('is_simulated', false)->where('status', 'confirmed')->count(),
            'ai_real_avg_latency_ms' => $realLatency === null ? null : (int) round((float) $realLatency),
        ];

        return view('reports.index', compact('statuses', 'properties', 'extractions', 'summary', 'statusDistribution'));
    }

    public function exportProperties(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $properties = $this->propertiesQuery($filters)
            ->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_dir'] ?? 'desc')
            ->get();

        $this->auditLogger->log(
            action: 'report.properties_exported',
            auditableType: Property::class,
            newValues: ['count' => $properties->count()],
            user: $request->user(),
        );

        return $this->exportService->exportPropertiesCsv($properties, 'ardila-propiedades-'.now()->format('Ymd-His').'.csv');
    }

    public function exportAiExtractions(Request $request): StreamedResponse
    {
        $extractions = $this->extractionsQuery($this->validatedFilters($request))->latest()->get();

        $this->auditLogger->log(
            action: 'report.ai_extractions_exported',
            auditableType: AiExtraction::class,
            newValues: ['count' => $extractions->count()],
            user: $request->user(),
        );

        return $this->exportService->exportAiExtractionsCsv($extractions, 'ardila-extracciones-ia-'.now()->format('Ymd-His').'.csv');
    }

    /** @return array{status_id?: int|string|null, date_from?: string|null, date_to?: string|null, search?: string|null, min_price?: int|float|string|null, max_price?: int|float|string|null, min_bedrooms?: int|string|null, sort_by?: string|null, sort_dir?: string|null} */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'status_id' => ['nullable', 'integer', 'exists:negotiation_statuses,id'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('date_from') ? ['after_or_equal:date_from'] : [])],
            'search' => ['nullable', 'string', 'max:255'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', ...($request->filled('min_price') ? ['gte:min_price'] : [])],
            'min_bedrooms' => ['nullable', 'integer', 'min:0'],
            'sort_by' => ['nullable', 'in:created_at,listing_price,arv,offer_price,address'],
            'sort_dir' => ['nullable', 'in:asc,desc'],
        ]);
    }

    /** @param array{status_id?: int|string|null, date_from?: string|null, date_to?: string|null, search?: string|null, min_price?: int|float|string|null, max_price?: int|float|string|null, min_bedrooms?: int|string|null, sort_by?: string|null, sort_dir?: string|null} $filters */
    private function propertiesQuery(array $filters): Builder
    {
        $query = Property::with(['negotiationStatus', 'assignedUser'])->withCount('comparables');

        if (! empty($filters['status_id'])) {
            $query->where('negotiation_status_id', $filters['status_id']);
        }

        $search = trim($filters['search'] ?? '');
        if ($search !== '') {
            $query->where(function (Builder $searchQuery) use ($search): void {
                $searchQuery->where('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('zip_code', 'like', "%{$search}%");
            });
        }

        if (isset($filters['min_price'])) {
            $query->where('listing_price', '>=', $filters['min_price']);
        }
        if (isset($filters['max_price'])) {
            $query->where('listing_price', '<=', $filters['max_price']);
        }
        if (isset($filters['min_bedrooms'])) {
            $query->where('bedrooms', '>=', $filters['min_bedrooms']);
        }

        return $this->applyDateFilters($query, $filters);
    }

    /** @param array{status_id?: int|string|null, date_from?: string|null, date_to?: string|null} $filters */
    private function extractionsQuery(array $filters): Builder
    {
        $query = AiExtraction::with(['property', 'user']);

        if (! empty($filters['status_id'])) {
            $query->whereHas('property', fn (Builder $propertyQuery) => $propertyQuery
                ->where('negotiation_status_id', $filters['status_id']));
        }

        return $this->applyDateFilters($query, $filters);
    }

    /** @param array{status_id?: int|string|null, date_from?: string|null, date_to?: string|null} $filters */
    private function applyDateFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query;
    }
}
