<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Eloquent model for a single inward/outward movement row.
class Inward extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'material_id', 'date', 'quantity'];

    protected $casts = [
        'date' => 'date',
        'quantity' => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
