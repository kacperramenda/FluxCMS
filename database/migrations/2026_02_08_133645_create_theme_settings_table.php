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
        Schema::create('theme_settings', function (Blueprint $table) {
            $table->id();

            // Kolory
            $table->string('color_primary')->default('#3b82f6'); // blue-500
            $table->string('color_secondary')->default('#8b5cf6'); // violet-500
            $table->string('color_accent')->default('#f59e0b'); // amber-500
            $table->string('color_success')->default('#10b981'); // green-500
            $table->string('color_warning')->default('#f59e0b'); // amber-500
            $table->string('color_error')->default('#ef4444'); // red-500
            $table->string('color_info')->default('#3b82f6'); // blue-500

            // Kolory tła i tekstu
            $table->string('color_background')->default('#ffffff');
            $table->string('color_background_secondary')->default('#f9fafb'); // gray-50
            $table->string('color_text')->default('#111827'); // gray-900
            $table->string('color_text_secondary')->default('#6b7280'); // gray-500

            // Typografia - Czcionki
            $table->string('font_family_heading')->default('Inter, system-ui, sans-serif');
            $table->string('font_family_body')->default('Inter, system-ui, sans-serif');

            // Typografia - Rozmiary nagłówków (w rem)
            $table->decimal('font_size_h1', 4, 2)->default(3.75); // 60px
            $table->decimal('font_size_h2', 4, 2)->default(3.00); // 48px
            $table->decimal('font_size_h3', 4, 2)->default(2.25); // 36px
            $table->decimal('font_size_h4', 4, 2)->default(1.875); // 30px
            $table->decimal('font_size_h5', 4, 2)->default(1.5); // 24px
            $table->decimal('font_size_h6', 4, 2)->default(1.25); // 20px

            // Typografia - Rozmiary tekstu (w rem)
            $table->decimal('font_size_base', 4, 2)->default(1.00); // 16px
            $table->decimal('font_size_small', 4, 2)->default(0.875); // 14px
            $table->decimal('font_size_large', 4, 2)->default(1.125); // 18px

            // Typografia - Wagi czcionek
            $table->integer('font_weight_heading')->default(700); // bold
            $table->integer('font_weight_body')->default(400); // normal
            $table->integer('font_weight_bold')->default(600); // semibold

            // Typografia - Line height
            $table->decimal('line_height_heading', 3, 2)->default(1.2);
            $table->decimal('line_height_body', 3, 2)->default(1.6);

            // Spacing (w rem)
            $table->decimal('spacing_base', 4, 2)->default(1.00); // 16px
            $table->decimal('spacing_section', 4, 2)->default(5.00); // 80px

            // Border Radius (w rem)
            $table->decimal('border_radius_small', 4, 2)->default(0.25); // 4px
            $table->decimal('border_radius_medium', 4, 2)->default(0.5); // 8px
            $table->decimal('border_radius_large', 4, 2)->default(1.0); // 16px

            // Inne ustawienia
            $table->string('button_style')->default('rounded'); // rounded, square, pill
            $table->integer('max_content_width')->default(1280); // px

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};
