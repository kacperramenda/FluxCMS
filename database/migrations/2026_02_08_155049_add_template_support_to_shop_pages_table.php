<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add template_id column
        Schema::table('shop_pages', function (Blueprint $table) {
            $table->foreignId('template_id')->nullable()->after('slug')->constrained('templates')->nullOnDelete();
        });

        // Add new page_content column
        Schema::table('shop_pages', function (Blueprint $table) {
            $table->json('page_content')->nullable()->after('content');
        });

        // Copy data from content to page_content
        DB::table('shop_pages')->update(['page_content' => DB::raw('content')]);

        // Drop old content column
        Schema::table('shop_pages', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back content column
        Schema::table('shop_pages', function (Blueprint $table) {
            $table->json('content')->nullable()->after('slug');
        });

        // Copy data from page_content to content
        DB::table('shop_pages')->update(['content' => DB::raw('page_content')]);

        // Drop page_content and template_id columns
        Schema::table('shop_pages', function (Blueprint $table) {
            $table->dropForeign(['template_id']);
            $table->dropColumn(['page_content', 'template_id']);
        });
    }
};
