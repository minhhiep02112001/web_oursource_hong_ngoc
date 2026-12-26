<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AbstractModel extends Model
{
    protected static function booted()
    {
        static::created(function ($model) {
            self::logAction('created', $model, $model->getAttributes());
        });


        static::updated(function ($model) {
            self::logAction('updated', $model,   $model->getAttributes());
        });


        static::deleted(function ($model) {
            self::logAction('deleted', $model, $model->getAttributes());
        });
    }

    protected static function logAction($action, $model, $value)
    {
        $user = Auth::guard('admin')->user();
        ModelActionLog::create([
            'uid' => $user ? $user->id : null,
            'action' => $action,
            'note' => ucfirst($action) . " {$model->table} " . (!empty($model->id) ? ' có id là:' .  $model->id : ''),
            'module' => $model->table,
            'module_id' => $model->id,
            'data' =>  json_encode($value),
            'ip' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
            'time' => now(),
        ]);
    }
}
