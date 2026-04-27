<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowRecord extends Model
{
    use HasFactory;

    public const STATUS_BORROWED = 'BORROWED';
    public const STATUS_RETURNED = 'RETURNED';
    public const STATUS_OVERDUE = 'OVERDUE';

    protected $fillable = [
        'item_id',
        'borrower_name',
        'borrower_contact',
        'quantity',
        'borrowed_at',
        'expected_return_at',
        'returned_at',
        'status',
        'created_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'borrowed_at' => 'datetime',
        'expected_return_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
