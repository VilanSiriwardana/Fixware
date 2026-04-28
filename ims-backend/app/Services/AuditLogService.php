<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuditLogService
{
    public const ACTION_ITEM_CREATED = 'ITEM_CREATED';
    public const ACTION_ITEM_UPDATED = 'ITEM_UPDATED';
    public const ACTION_ITEM_DELETED = 'ITEM_DELETED';
    public const ACTION_ITEM_BORROWED = 'ITEM_BORROWED';
    public const ACTION_ITEM_RETURNED = 'ITEM_RETURNED';
    public const ACTION_USER_CREATED = 'USER_CREATED';
    public const ACTION_USER_UPDATED = 'USER_UPDATED';
    public const ACTION_USER_DELETED = 'USER_DELETED';
    public const ACTION_PLACE_CREATED = 'PLACE_CREATED';
    public const ACTION_PLACE_DELETED = 'PLACE_DELETED';
    public const ACTION_CUPBOARD_CREATED = 'CUPBOARD_CREATED';
    public const ACTION_CUPBOARD_DELETED = 'CUPBOARD_DELETED';
    public const ACTION_BORROW_CREATED = 'BORROW_CREATED';
    public const ACTION_BORROW_UPDATED = 'BORROW_UPDATED';

    public const ENTITY_ITEM = 'ITEM';
    public const ENTITY_USER = 'USER';
    public const ENTITY_PLACE = 'PLACE';
    public const ENTITY_CUPBOARD = 'CUPBOARD';
    public const ENTITY_BORROW = 'BORROW';

    public function log(
        string $action,
        string $entityType,
        int $entityId,
        ?array $oldValue,
        ?array $newValue
    ): ?AuditLog {
        try {
            $userId = auth()->id();

            if (! is_int($userId)) {
                return null;
            }

            return AuditLog::query()->create([
                'user_id' => $userId,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'old_value' => $oldValue,
                'new_value' => $newValue,
                'ip_address' => request()->ip(),
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            Log::warning('Audit log write failed.', [
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    public function logChange(Model $model, array $old, array $new): ?AuditLog
    {
        $entityType = strtoupper(class_basename($model));

        return $this->log(
            action: $entityType.'_UPDATED',
            entityType: $entityType,
            entityId: (int) $model->getKey(),
            oldValue: $old,
            newValue: $new,
        );
    }
}
