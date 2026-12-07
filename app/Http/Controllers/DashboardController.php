<?php

namespace App\Http\Controllers;

use App\Models\AiExtraction;
use App\Models\AuditLog;
use App\Models\Comparable;
use App\Models\NegotiationStatus;
use App\Models\Property;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProperties = Property::withTrashed()->count();
        $registeredProperties = Property::count();
        $activeProperties = Property::activePortfolio()->count();
        $archivedProperties = Property::withTrashed()->where(function ($query): void {
            $query->whereNotNull('deleted_at')
                ->orWhereHas('negotiationStatus', fn ($statusQuery) => $statusQuery->where('slug', 'archivada'));
        })->count();
        $closedProperties = Property::whereHas('negotiationStatus', fn ($q) => $q->where('slug', 'cerrada'))->count();
        $discardedProperties = Property::whereHas('negotiationStatus', fn ($q) => $q->where('slug', 'descartada'))->count();
        $totalComparables = Comparable::count();
        $totalArv = (float) Property::activePortfolio()->whereNotNull('arv')->sum('arv');

        $statusesWithCounts = NegotiationStatus::withCount('properties')
            ->orderBy('sort_order')
            ->get();

        $analyzedSlugs = ['en-analisis', 'en-contacto', 'oferta-realizada', 'en-negociacion'];
        $negotiatingSlugs = ['en-contacto', 'oferta-realizada', 'en-negociacion'];

        $analyzedCount = Property::activePortfolio()->whereHas('negotiationStatus', fn ($q) => $q->whereIn('slug', $analyzedSlugs))->count();
        $negotiatingCount = Property::activePortfolio()->whereHas('negotiationStatus', fn ($q) => $q->whereIn('slug', $negotiatingSlugs))->count();

        $aiTotal = AiExtraction::count();
        $aiConfirmed = AiExtraction::where('status', 'confirmed')->count();
        $aiFailed = AiExtraction::where('status', 'failed')->count();
        $realExtractions = AiExtraction::where('is_simulated', false);
        $aiRealTotal = (clone $realExtractions)->count();
        $aiSimulatedTotal = AiExtraction::where('is_simulated', true)->count();
        $aiProviders = (clone $realExtractions)->distinct()->orderBy('provider')->pluck('provider')->all();
        $aiRealConfirmed = (clone $realExtractions)->where('status', 'confirmed')->count();
        $aiRealFailed = (clone $realExtractions)->where('status', 'failed')->count();
        $realLatency = (clone $realExtractions)->whereNotNull('latency_ms')->avg('latency_ms');
        $aiAvgLatency = $realLatency === null ? null : (int) round((float) $realLatency);
        $aiConfirmRate = $aiTotal > 0 ? round(($aiConfirmed / $aiTotal) * 100, 1) : 0.0;

        $recentProperties = Property::with(['negotiationStatus', 'assignedUser'])
            ->withCount('comparables')
            ->latest()
            ->limit(6)
            ->get();

        $recentActivity = AuditLog::with('user')
            ->latest('created_at')
            ->limit(8)
            ->get();
        $historicalProviders = AiExtraction::whereIn('id', $recentActivity
            ->filter(fn (AuditLog $log): bool => class_basename($log->auditable_type ?? '') === 'AiExtraction')
            ->pluck('auditable_id'))->pluck('provider', 'id');
        $activityProviders = $recentActivity->mapWithKeys(fn (AuditLog $log): array => [
            $log->id => $log->new_values['provider']
                ?? (class_basename($log->auditable_type ?? '') === 'AiExtraction' ? $historicalProviders[$log->auditable_id] ?? null : null),
        ])->all();

        $statusChartData = [
            'labels' => $statusesWithCounts->pluck('name')->values()->all(),
            'counts' => $statusesWithCounts->pluck('properties_count')->values()->all(),
            'colors' => $statusesWithCounts->pluck('color')->values()->all(),
        ];

        $aiChartData = [
            'labels' => [__('Confirmadas'), __('Pendientes'), __('Fallidas'), __('Descartadas')],
            'counts' => [
                $aiRealConfirmed,
                (clone $realExtractions)->where('status', 'pending_review')->count(),
                $aiRealFailed,
                (clone $realExtractions)->where('status', 'discarded')->count(),
            ],
        ];

        return view('dashboard.index', compact(
            'totalProperties',
            'registeredProperties',
            'activeProperties',
            'archivedProperties',
            'closedProperties',
            'discardedProperties',
            'aiRealTotal',
            'aiSimulatedTotal',
            'aiProviders',
            'aiRealConfirmed',
            'aiRealFailed',
            'totalComparables',
            'totalArv',
            'analyzedCount',
            'negotiatingCount',
            'statusesWithCounts',
            'aiTotal',
            'aiConfirmed',
            'aiFailed',
            'aiAvgLatency',
            'aiConfirmRate',
            'recentProperties',
            'recentActivity',
            'activityProviders',
            'statusChartData',
            'aiChartData',
        ));
    }
}
