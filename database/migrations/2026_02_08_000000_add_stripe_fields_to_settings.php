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
        Schema::table('settings', function (Blueprint $table) {
            // Stripe Integration
            $table->boolean('stripe_enabled')->default(false)->after('enable_ecommerce');
            $table->string('stripe_publishable_key')->nullable()->after('stripe_enabled');
            $table->string('stripe_secret_key')->nullable()->after('stripe_publishable_key');
            $table->string('stripe_webhook_secret')->nullable()->after('stripe_secret_key');
            $table->boolean('stripe_test_mode')->default(true)->after('stripe_webhook_secret');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'stripe_enabled',
                'stripe_publishable_key',
                'stripe_secret_key',
                'stripe_webhook_secret',
                'stripe_test_mode',
            ]);
        });
    }
};
