<?php
namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityLogService
{
    public function log(string $action, string $description = null, Model $model = null, $old = null, $new = null): ActivityLog
    {
        return ActivityLog::log(
            auth()->id(),
            $action,
            $description,
            $model ? get_class($model) : null,
            $model ? $model->id : null,
            $old,
            $new
        );
    }

    public function logLogin($user): void
    {
        $this->log('login', "User {$user->name} logged in.");
    }

    public function logLogout($user): void
    {
        $this->log('logout', "User {$user->name} logged out.");
    }

    public function logCreate(Model $model, string $description = null): void
    {
        $this->log('create', $description ?? class_basename($model) . ' created', $model, null, $model->toArray());
    }

    public function logUpdate(Model $model, $oldValues, $newValues, string $description = null): void
    {
        $this->log('update', $description ?? class_basename($model) . ' updated', $model, $oldValues, $newValues);
    }

    public function logDelete(Model $model, string $description = null): void
    {
        $this->log('delete', $description ?? class_basename($model) . ' deleted', $model, $model->toArray(), null);
    }

    public function logModelAction(string $action, Model $model, string $description = null): void
    {
        $this->log($action, $description, $model);
    }

    public function getRecent(int $limit = 50)
    {
        return ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getByUser($userId, int $limit = 50)
    {
        return ActivityLog::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getByModel(string $modelType, $modelId = null, int $limit = 50)
    {
        return ActivityLog::byModel($modelType, $modelId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getByAction(string $action, int $limit = 50)
    {
        return ActivityLog::byAction($action)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
