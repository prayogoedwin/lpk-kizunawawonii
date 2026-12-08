<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->string('heading_id')->nullable();
            $table->string('heading_ja')->nullable();
            $table->text('intro_id')->nullable();
            $table->text('intro_ja')->nullable();
            $table->string('phone_label')->nullable();
            $table->string('phone_href')->nullable();
            $table->string('hours_id')->nullable();
            $table->string('hours_ja')->nullable();
            $table->string('whatsapp_label_id')->nullable();
            $table->string('whatsapp_label_ja')->nullable();
            $table->string('whatsapp_url', 2048)->nullable();
            $table->string('email')->nullable();
            $table->string('email_label_id')->nullable();
            $table->string('email_label_ja')->nullable();
            $table->string('organization')->nullable();
            $table->string('address_id')->nullable();
            $table->string('address_ja')->nullable();
            $table->string('copyright')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
