<?php

namespace App\Http\Controllers;

use App\Http\Requests\Evaluation\StoreEvaluationResultRequest;
use App\Models\EvaluationResult;
use App\Models\EvaluationSession;
use App\Services\Audit\AuditLoggerService;
use App\Services\Evaluation\AcademicEvaluationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function __construct(
        private readonly AcademicEvaluationService $evaluationService,
        private readonly AuditLoggerService $auditLogger,
    ) {}

    public function index(): View
    {
        $sessions = EvaluationSession::with('evaluator')
            ->withCount('results')
            ->latest()
            ->get()
            ->map(function (EvaluationSession $session) {
                $session->metrics = $this->evaluationService->calculateSessionMetrics($session);

                return $session;
            });

        return view('evaluations.index', compact('sessions'));
    }

    public function storeSession(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $session = EvaluationSession::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'evaluator_id' => $request->user()->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $this->auditLogger->log(
            action: 'evaluation.session_created',
            auditableType: EvaluationSession::class,
            auditableId: $session->id,
            newValues: ['title' => $session->title],
            user: $request->user(),
        );

        return redirect()->route('evaluations.show', $session)
            ->with('success', __('Sesión de evaluación académica creada.'));
    }

    public function show(EvaluationSession $session): View
    {
        $session->load(['evaluator', 'results' => fn ($q) => $q->orderBy('reference_case_code')->orderBy('method')]);
        $metrics = $this->evaluationService->calculateSessionMetrics($session);

        return view('evaluations.show', compact('session', 'metrics'));
    }

    public function storeResult(StoreEvaluationResultRequest $request, EvaluationSession $session): RedirectResponse
    {
        $data = $request->validated();

        $sum = $data['fields_correct'] + $data['fields_incorrect'] + $data['fields_omitted'];
        if ($sum !== (int) $data['fields_evaluated']) {
            return back()
                ->withInput()
                ->withErrors(['fields_evaluated' => __('La suma de correctos + incorrectos + omitidos debe igualar los campos evaluados.')]);
        }

        DB::transaction(function () use ($session, $data): void {
            $lockedSession = EvaluationSession::query()->lockForUpdate()->findOrFail($session->id);
            $this->ensureSessionIsOpen($lockedSession);

            EvaluationResult::updateOrCreate(
                [
                    'evaluation_session_id' => $session->id,
                    'reference_case_code' => strtoupper(trim($data['reference_case_code'])),
                    'method' => $data['method'],
                ],
                [
                    'property_id' => $data['property_id'] ?? null,
                    'duration_seconds' => $data['duration_seconds'],
                    'fields_evaluated' => $data['fields_evaluated'],
                    'fields_correct' => $data['fields_correct'],
                    'fields_incorrect' => $data['fields_incorrect'],
                    'fields_omitted' => $data['fields_omitted'],
                    'analyst_corrections' => $data['analyst_corrections'] ?? 0,
                    'total_errors' => $data['total_errors'],
                    'reference_data' => ['case_code' => strtoupper(trim($data['reference_case_code']))],
                    'recorded_data' => ['method' => $data['method'], 'duration_seconds' => $data['duration_seconds']],
                    'notes' => $data['notes'] ?? null,
                ]
            );
        });

        return redirect()->route('evaluations.show', $session)
            ->with('success', __('Resultado de evaluación registrado correctamente.'));
    }

    private function ensureSessionIsOpen(EvaluationSession $session): void
    {
        if ($session->status === 'completed') {
            throw ValidationException::withMessages([
                'session' => __('La sesión está completada y no admite nuevas mediciones.'),
            ]);
        }
    }

    public function complete(Request $request, EvaluationSession $session): RedirectResponse
    {
        DB::transaction(function () use ($request, $session): void {
            $lockedSession = EvaluationSession::query()->lockForUpdate()->findOrFail($session->id);
            if ($lockedSession->status === 'completed') {
                return;
            }

            $lockedSession->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->auditLogger->log(
                action: 'evaluation.session_completed',
                auditableType: EvaluationSession::class,
                auditableId: $session->id,
                user: $request->user(),
            );
        });

        return redirect()->route('evaluations.show', $session)
            ->with('success', __('Sesión marcada como completada.'));
    }
}
