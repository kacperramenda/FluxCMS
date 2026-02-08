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
        Schema::table('theme_settings', function (Blueprint $table) {
            // Zmiana precyzji dla rozmiarów nagłówków (z 4,2 na 5,3)
            $table->decimal('font_size_h1', 5, 3)->default(3.75)->change();
            $table->decimal('font_size_h2', 5, 3)->default(3.00)->change();
            $table->decimal('font_size_h3', 5, 3)->default(2.25)->change();
            $table->decimal('font_size_h4', 5, 3)->default(1.875)->change();
            $table->decimal('font_size_h5', 5, 3)->default(1.5)->change();
            $table->decimal('font_size_h6', 5, 3)->default(1.25)->change();

            // Zmiana precyzji dla rozmiarów tekstu (z 4,2 na 5,3)
            $table->decimal('font_size_base', 5, 3)->default(1.00)->change();
            $table->decimal('font_size_small', 5, 3)->default(0.875)->change();
            $table->decimal('font_size_large', 5, 3)->default(1.125)->change();

            // Zmiana precyzji dla spacing (z 4,2 na 5,3)
            $table->decimal('spacing_base', 5, 3)->default(1.00)->change();
            $table->decimal('spacing_section', 5, 3)->default(5.00)->change();

            // Zmiana precyzji dla border radius (z 4,2 na 5,3)
            $table->decimal('border_radius_small', 5, 3)->default(0.25)->change();
            $table->decimal('border_radius_medium', 5, 3)->default(0.5)->change();
            $table->decimal('border_radius_large', 5, 3)->default(1.0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            // Przywrócenie poprzedniej precyzji (5,3 -> 4,2)
            $table->decimal('font_size_h1', 4, 2)->default(3.75)->change();
            $table->decimal('font_size_h2', 4, 2)->default(3.00)->change();
            $table->decimal('font_size_h3', 4, 2)->default(2.25)->change();
            $table->decimal('font_size_h4', 4, 2)->default(1.875)->change();
            $table->decimal('font_size_h5', 4, 2)->default(1.5)->change();
            $table->decimal('font_size_h6', 4, 2)->default(1.25)->change();

            $table->decimal('font_size_base', 4, 2)->default(1.00)->change();
            $table->decimal('font_size_small', 4, 2)->default(0.875)->change();
            $table->decimal('font_size_large', 4, 2)->default(1.125)->change();

            $table->decimal('spacing_base', 4, 2)->default(1.00)->change();
            $table->decimal('spacing_section', 4, 2)->default(5.00)->change();

            $table->decimal('border_radius_small', 4, 2)->default(0.25)->change();
            $table->decimal('border_radius_medium', 4, 2)->default(0.5)->change();
            $table->decimal('border_radius_large', 4, 2)->default(1.0)->change();
        });
    }
};
