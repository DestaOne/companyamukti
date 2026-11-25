<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(fn (Model $model) => static::logActivity($model, 'created'));
        static::updated(fn (Model $model) => static::logActivity($model, 'updated'));
        static::deleted(fn (Model $model) => static::logActivity($model, 'deleted'));
    }

    protected static function logActivity(Model $model, string $action): void
    {
        $subject = config('activity.subjects.'.$model::class, []);
        $name = isset($subject['name']) ? $model->getAttribute($subject['name']) : null;

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => trim(config("activity.actions.{$action}").' '.($subject['label'] ?? class_basename($model)).($name ? ": {$name}" : '')),
            // Model boleh menentukan lokasinya sendiri lewat activityLocation()
            'location' => method_exists($model, 'activityLocation') ? $model->activityLocation() : ($subject['location'] ?? null),
            'ip_address' => request()->ip(),
            'subject_type' => $model::class,
            'subject_id' => $model->getKey(),
            'changes' => $action === 'updated' ? $model->getChanges() : null,
        ]);
    }
}
