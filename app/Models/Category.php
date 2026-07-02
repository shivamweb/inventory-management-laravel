<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

// Eloquent model for the "categories" master. Supports soft deletes so a
// category can be hidden without dropping historical material rows that
// reference it.
class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    // A category owns many materials.
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }
}
