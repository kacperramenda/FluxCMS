<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nazwa szablonu
            $table->string('slug')->unique(); // Slug dla identyfikacji
            $table->text('description')->nullable(); // Opis szablonu
            $table->json('components')->nullable(); // Komponenty strony (JSON)
            $table->string('thumbnail')->nullable(); // Miniatura szablonu
            $table->boolean('is_active')->default(true); // Czy szablon jest aktywny
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
