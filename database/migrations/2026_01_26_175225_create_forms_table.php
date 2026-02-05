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
        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('handle')->unique();
            $table->json('schema');

            $table->string('emails_to')->nullable();
            $table->string('subject')->default('Nowe zgłoszenie z formularza');
            $table->string('success_message')->default('Dziękujemy za wiadomość!');
            $table->string('submit_label')->default('Wyślij');

            $table->json('smtp_settings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forms');
    }
};
