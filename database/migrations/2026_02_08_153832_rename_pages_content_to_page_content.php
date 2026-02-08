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
        // Add new page_content column
        Schema::table('pages', function (Blueprint $table) {
            $table->json('page_content')->nullable()->after('content');
        });

        // Copy data from content to page_content
        DB::table('pages')->update(['page_content' => DB::raw('content')]);

        // Drop old content column
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back content column
        Schema::table('pages', function (Blueprint $table) {
            $table->json('content')->nullable()->after('template_id');
        });

        // Copy data from page_content to content
        DB::table('pages')->update(['content' => DB::raw('page_content')]);

        // Drop page_content column
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('page_content');
        });
    }
};
