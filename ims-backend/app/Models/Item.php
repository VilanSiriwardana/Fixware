<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    public const STATUS_IN_STORE = 'IN_STORE';
    public const STATUS_BORROWED = 'BORROWED';
    public const STATUS_DAMAGED = 'DAMAGED';
    public const STATUS_MISSING = 'MISSING';

    protected $fillable = [
        'name',
        'code',
        'description',
        'quantity',
        'min_quantity',
        'serial_number',
        'image_url',
        'place_id',
        'status',
        'created_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'min_quantity' => 'integer',
    ];

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function borrowRecords(): HasMany
    {
        return $this->hasMany(BorrowRecord::class);
    }
}
