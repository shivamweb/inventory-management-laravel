<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

// Eloquent model for a material. Soft deletes so a material can be hidden from
// the manage screen without losing historical inward records.
class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['category_id', 'name', 'opening_balance'];

    // Cast the opening balance to a float so arithmetic on the manage page works
    // without extra conversions.
    protected $casts = [
        'opening_balance' => 'float',
    ];

    // A material belongs to a single category.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // A material has many inward/outward movement rows.
    public function inwards(): HasMany
    {
        return $this->hasMany(Inward::class);
    }

    // Helper used by the manage page to compute:
    // current balance = opening balance + sum(all inward quantities, incl. negatives)
    public function currentBalance(): float
    {
        return (float) $this->opening_balance + (float) $this->inwards()->sum('quantity');
    }
}
