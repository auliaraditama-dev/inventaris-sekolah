<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @method bool restore()
 * @method bool forceDelete()
 * @method static \Illuminate\Database\Eloquent\Builder|Item withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Item onlyTrashed()
 */
class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sku',
        'name',
        'stock',
        'category_id',
        'description',
        'qr_code'
    ];

    protected $casts = [
        'stock' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $item) {
            if (!$item->qr_code) {
                $item->qr_code = (string) Str::uuid();
            }
        });
    }

    public function borrowItems(): HasMany
    {
        return $this->hasMany(BorrowItem::class);
    }

    public function activeBorrows()
    {
        return $this->borrowItems()->whereHas('borrow', function ($query) {
            $query->whereNull('returned_at');
        });
    }

    public function isBorrowed(): bool
    {
        return $this->activeBorrows()->exists();
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
