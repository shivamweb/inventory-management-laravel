<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration for the "inwards" table. Each row records one inward/outward
// movement of quantity for a material on a specific date. Negative quantity
// is treated as outward (removal) and positive as inward (addition).
return new class extends Migration {
    public function up(): void
    {
        Schema::create('inwards', function (Blueprint $table) {
            $table->id();                                              // internal inward id (unique + auto increment)
            $table->foreignId('category_id')                           // captured for reporting even though it is derivable via material
                  ->constrained('categories')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->foreignId('material_id')                           // link to materials.id
                  ->constrained('materials')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->date('date');                                      // date of the inward/outward movement
            $table->decimal('quantity', 12, 2);                        // quantity (may be negative for outward)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inwards');
    }
};
