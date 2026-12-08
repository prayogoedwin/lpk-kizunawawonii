<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('key');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_locked')->default(false);
            $table->string('heading_id')->nullable();
            $table->string('heading_ja')->nullable();
            $table->string('note_id')->nullable();
            $table->string('note_ja')->nullable();
            $table->longText('body_id')->nullable();
            $table->longText('body_ja')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();

            $table->unique(['page_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
    }
};
