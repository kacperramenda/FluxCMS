<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $fillable = [
        'site_title',
        'site_tagline',
        'site_description',
        'favicon',
        'logo',
        'contact_email',
        'contact_phone',
        'contact_address',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        'enable_blog',
        'enable_ecommerce',
        'default_meta_title',
        'default_meta_description',
        'default_og_image',
        'google_analytics_id',
        'header_scripts',
        'footer_scripts',
        'footer_text',
        'copyright_text',
        // Stripe Integration
        'stripe_enabled',
        'stripe_publishable_key',
        'stripe_secret_key',
        'stripe_webhook_secret',
        'stripe_test_mode',
    ];

    protected $casts = [
        'enable_blog' => 'boolean',
        'enable_ecommerce' => 'boolean',
        'stripe_enabled' => 'boolean',
        'stripe_test_mode' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('global_settings');
            \Illuminate\Support\Facades\Cache::forget('global_menus');
            // Clear all page caches since settings affect the entire site
            clearCmsCache();
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('global_settings');
            \Illuminate\Support\Facades\Cache::forget('global_menus');
            clearCmsCache();
        });
    }

    public static function get()
    {
        return static::firstOrCreate([]);
    }
}
