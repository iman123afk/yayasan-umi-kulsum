<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            self::logActivity('create', $model);
        });

        static::updated(function ($model) {
            self::logActivity('update', $model);
        });

        static::deleted(function ($model) {
            self::logActivity('delete', $model);
        });
    }

    protected static function logActivity($action, $model)
    {
        $type = strtolower(class_basename($model));
        $description = self::getDescription($action, $model);

        ActivityLog::create([
            'type' => $type,
            'action' => $action,
            'description' => $description,
            'user_id' => Auth::check() ? Auth::id() : 1
        ]);
    }

    protected static function getDescription($action, $model)
    {
        $modelName = strtolower(class_basename($model));
        $title = $model->title ?? $model->judul ?? '';

        switch ($action) {
            case 'create':
                return "{$modelName} baru \"{$title}\" telah ditambahkan";
            case 'update':
                return "{$modelName} \"{$title}\" telah diperbarui";
            case 'delete':
                return "{$modelName} \"{$title}\" telah dihapus";
            default:
                return "Aktivitas pada {$modelName} \"{$title}\"";
        }
    }
} 