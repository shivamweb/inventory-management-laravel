<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration for the "materials" table. Each material belongs to a category and
// stores an opening balance that is captured only at creation time.
return new class extends Migration {
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();                                               // internal material id (unique + auto increment)
            $table->foreignId('category_id')                            // link to categories.id
                  ->constrained('categories')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->string('name');                                     // material name (alpha-numeric, validated in the controller)
            $table->decimal('opening_balance', 12, 2);                  // opening balance with max 2 decimal digits
            $table->softDeletes();                                      // soft delete flag for the "Delete" action on the manage page
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
