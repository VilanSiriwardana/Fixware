<?php

namespace App\Observers;

use App\Models\User;
use App\Services\AuditLogService;

class UserObserver
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function created(User $user): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_USER_CREATED,
            entityType: AuditLogService::ENTITY_USER,
            entityId: $user->id,
            oldValue: null,
            newValue: [
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $user->role_id,
                'is_active' => $user->is_active,
            ],
        );
    }

    public function updated(User $user): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_USER_UPDATED,
            entityType: AuditLogService::ENTITY_USER,
            entityId: $user->id,
            oldValue: [
                'name' => $user->getOriginal('name'),
                'email' => $user->getOriginal('email'),
                'role_id' => $user->getOriginal('role_id'),
                'is_active' => $user->getOriginal('is_active'),
            ],
            newValue: [
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $user->role_id,
                'is_active' => $user->is_active,
            ],
        );
    }

    public function deleted(User $user): void
    {
        $this->auditLogService->log(
            action: AuditLogService::ACTION_USER_DELETED,
            entityType: AuditLogService::ENTITY_USER,
            entityId: $user->id,
            oldValue: [
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $user->role_id,
                'is_active' => $user->is_active,
                'created_by' => $user->created_by,
                'last_login_at' => optional($user->last_login_at)->toISOString(),
            ],
            newValue: null,
        );
    }
}
