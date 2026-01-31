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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // General
            $table->string('site_title')->default('FluxCMS');
            $table->string('site_tagline')->nullable();
            $table->text('site_description')->nullable();
            $table->string('favicon')->nullable();
            $table->string('logo')->nullable();

            // Contact
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('contact_address')->nullable();

            // Social Media
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();

            // Features
            $table->boolean('enable_blog')->default(true);
            $table->boolean('enable_ecommerce')->default(false);

            // SEO Defaults
            $table->string('default_meta_title')->nullable();
            $table->text('default_meta_description')->nullable();
            $table->string('default_og_image')->nullable();

            // Analytics & Scripts
            $table->string('google_analytics_id')->nullable();
            $table->text('header_scripts')->nullable();
            $table->text('footer_scripts')->nullable();

            // Footer
            $table->text('footer_text')->nullable();
            $table->string('copyright_text')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
