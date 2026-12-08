<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('image_path', 2048);
            $table->decimal('focus_x', 3, 2)->default(0.55);
            $table->decimal('focus_y', 3, 2)->default(0.45);
            $table->string('title_id');
            $table->string('title_ja')->nullable();
            $table->text('description_id')->nullable();
            $table->text('description_ja')->nullable();
            $table->string('button_label_id')->nullable();
            $table->string('button_label_ja')->nullable();
            $table->string('button_url', 2048)->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
