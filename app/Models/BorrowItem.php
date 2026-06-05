<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrow_id',
        'item_id',
        'condition',
        'amount'
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    public function borrow(): BelongsTo
    {
        return $this->belongsTo(Borrow::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function isActive(): bool
    {
        return $this->borrow && $this->borrow->returned_at === null;
    }
}
