<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const ACTION_LABELS = [
        'auth.login' => 'Inicio de sesión',
        'auth.logout' => 'Cierre de sesión',
        'auth.password_reset' => 'Contraseña restablecida',
        'property.created' => 'Propiedad registrada',
        'property.updated' => 'Propiedad actualizada',
        'property.status_changed' => 'Estado de negociación actualizado',
        'property.archived' => 'Propiedad archivada',
        'property.image_uploaded' => 'Fotografía incorporada',
        'property.image_updated' => 'Fotografía actualizada',
        'property.image_deleted' => 'Fotografía eliminada',
        'comparable.created' => 'Comparable vinculado',
        'comparable.updated' => 'Comparable actualizado',
        'comparable.unlinked' => 'Comparable desvinculado',
        'ai.extracted' => 'Extracción de información',
        'ai.confirmed' => 'Información confirmada',
        'ai.failed' => 'Extracción fallida',
        'report.properties_exported' => 'Reporte de propiedades exportado',
        'report.ai_extractions_exported' => 'Reporte de extracciones exportado',
        'user.created' => 'Cuenta de usuario creada',
        'user.updated' => 'Acceso de usuario actualizado',
        'profile.updated' => 'Perfil actualizado',
        'profile.password_changed' => 'Contraseña actualizada',
        'evaluation.session_created' => 'Sesión de evaluación creada',
        'evaluation.session_completed' => 'Sesión de evaluación completada',
        'evaluation.result_recorded' => 'Medición académica registrada',
    ];

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActionLabelAttribute(): string
    {
        return __(self::ACTION_LABELS[$this->action] ?? 'Evento registrado');
    }

    public function getResourceLabelAttribute(): string
    {
        return __(match (class_basename($this->auditable_type ?? '')) {
            'Property' => 'Propiedad',
            'PropertyImage' => 'Fotografía de propiedad',
            'Comparable' => 'Comparable',
            'AiExtraction' => 'Extracción IA',
            'User' => 'Cuenta de usuario',
            'EvaluationSession' => 'Evaluación académica',
            'EvaluationResult' => 'Medición académica',
            default => 'Sistema',
        });
    }
}
