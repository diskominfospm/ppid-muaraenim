<?php

namespace App\Traits;

use App\Models\AuditLog;

/**
 * Trait Auditable — log otomatis created/updated/deleted ke audit_logs.
 * Exclude kolom sensitif (password, remember_token).
 */
trait Auditable
{
    protected static array $auditExclude = ['password', 'remember_token'];

    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            static::logAudit($model, 'created', [], $model->getAttributes());
        });

        static::updated(function ($model) {
            $oldValues = $model->getOriginal();
            $newValues = $model->getChanges();
            static::logAudit($model, 'updated', $oldValues, $newValues);
        });

        static::deleted(function ($model) {
            static::logAudit($model, 'deleted', $model->getOriginal(), []);
        });
    }

    protected static function logAudit($model, string $action, array $oldValues, array $newValues): void
    {
        // Filter kolom sensitif
        $exclude = static::$auditExclude;
        $oldValues = array_diff_key($oldValues, array_flip($exclude));
        $newValues = array_diff_key($newValues, array_flip($exclude));

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'old_values' => ! empty($oldValues) ? $oldValues : null,
            'new_values' => ! empty($newValues) ? $newValues : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
