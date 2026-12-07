<?php

namespace App\Services\Evaluation;

use App\Models\EvaluationSession;

class AcademicEvaluationService
{
    /**
     * Computes exact academic comparison metrics defined in CRITERIOS_ACEPTACION.md:
     * - E_IA: % of fields correctly extracted in AI-assisted runs
     * - R_T:  % time reduction ((T_manual - T_ai) / T_manual) * 100
     * - R_E:  % error reduction ((Err_manual - Err_ai) / Err_manual) * 100
     */
    public function calculateSessionMetrics(EvaluationSession $session): array
    {
        $results = $session->results()->get();
        $manual = $results->where('method', 'manual');
        $ai = $results->where('method', 'ai_assisted');

        $manualCount = $manual->count();
        $aiCount = $ai->count();

        $avgTimeManual = $manualCount > 0 ? round((float) $manual->avg('duration_seconds'), 2) : null;
        $avgTimeAi = $aiCount > 0 ? round((float) $ai->avg('duration_seconds'), 2) : null;

        $totalFieldsEvaluatedAi = (int) $ai->sum('fields_evaluated');
        $totalFieldsCorrectAi = (int) $ai->sum('fields_correct');
        $totalFieldsIncorrectAi = (int) $ai->sum('fields_incorrect');
        $totalFieldsOmittedAi = (int) $ai->sum('fields_omitted');
        $totalCorrectionsAi = (int) $ai->sum('analyst_corrections');

        $totalErrorsManual = (int) $manual->sum('total_errors');
        $totalErrorsAi = (int) $ai->sum('total_errors');

        $extractionAccuracyPct = $totalFieldsEvaluatedAi > 0
            ? round(($totalFieldsCorrectAi / $totalFieldsEvaluatedAi) * 100, 2)
            : null;

        $timeReductionPct = ($avgTimeManual !== null && $avgTimeManual > 0 && $avgTimeAi !== null)
            ? round((($avgTimeManual - $avgTimeAi) / $avgTimeManual) * 100, 2)
            : null;

        $errorReductionPct = ($manualCount > 0 && $totalErrorsManual > 0 && $aiCount > 0)
            ? round((($totalErrorsManual - $totalErrorsAi) / $totalErrorsManual) * 100, 2)
            : null;

        return [
            'manual_cases' => $manualCount,
            'ai_cases' => $aiCount,
            'avg_time_manual_sec' => $avgTimeManual,
            'avg_time_ai_sec' => $avgTimeAi,
            'fields_evaluated_ai' => $totalFieldsEvaluatedAi,
            'fields_correct_ai' => $totalFieldsCorrectAi,
            'fields_incorrect_ai' => $totalFieldsIncorrectAi,
            'fields_omitted_ai' => $totalFieldsOmittedAi,
            'analyst_corrections_ai' => $totalCorrectionsAi,
            'total_errors_manual' => $totalErrorsManual,
            'total_errors_ai' => $totalErrorsAi,
            'extraction_accuracy_pct' => $extractionAccuracyPct,
            'time_reduction_pct' => $timeReductionPct,
            'error_reduction_pct' => $errorReductionPct,
        ];
    }
}
