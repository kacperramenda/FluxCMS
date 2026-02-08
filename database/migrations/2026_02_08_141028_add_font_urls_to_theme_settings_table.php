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
            $table->text('font_heading_url')->nullable()->after('font_family_heading');
            $table->text('font_body_url')->nullable()->after('font_family_body');
            $table->boolean('auto_load_google_fonts')->default(true)->after('font_body_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('theme_settings', function (Blueprint $table) {
            $table->dropColumn(['font_heading_url', 'font_body_url', 'auto_load_google_fonts']);
        });
    }
};
