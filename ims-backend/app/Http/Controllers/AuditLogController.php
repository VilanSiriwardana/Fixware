<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuditLogIndexRequest;
use App\Http\Resources\AuditLogResource;
use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class AuditLogController extends Controller
{
    public function index(AuditLogIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $perPage = (int) ($filters['per_page'] ?? 15);

        $query = AuditLog::query()
            ->when($filters['entity_type'] ?? null, function ($builder, $entityType): void {
                $builder->where('entity_type', strtoupper($entityType));
            })
            ->when($filters['action'] ?? null, function ($builder, $action): void {
                $builder->where('action', strtoupper($action));
            })
            ->when($filters['user_id'] ?? null, function ($builder, $userId): void {
                $builder->where('user_id', $userId);
            })
            ->when($filters['created_at_from'] ?? null, function ($builder, $from): void {
                $builder->where('created_at', '>=', Carbon::parse($from)->startOfDay());
            })
            ->when($filters['created_at_to'] ?? null, function ($builder, $to): void {
                $builder->where('created_at', '<=', Carbon::parse($to)->endOfDay());
            })
            ->orderByDesc('created_at');

        $auditLogs = $query->paginate($perPage)->appends($request->query());

        return response()->json([
            'data' => AuditLogResource::collection($auditLogs->getCollection())->resolve(),
            'meta' => [
                'current_page' => $auditLogs->currentPage(),
                'last_page' => $auditLogs->lastPage(),
                'total' => $auditLogs->total(),
            ],
        ]);
    }
}
