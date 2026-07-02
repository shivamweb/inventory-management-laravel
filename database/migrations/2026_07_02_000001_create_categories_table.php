<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration for the "categories" master table (e.g. Raw material, Finish goods, Spares, Machines, others).
return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();                 // auto-incrementing primary key
            $table->string('name')->unique(); // category display name; must be unique across the master
            $table->softDeletes();        // enables soft delete for categories
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
