<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_id');
            $table->string('title_ja')->nullable();
            $table->text('excerpt_id')->nullable();
            $table->text('excerpt_ja')->nullable();
            $table->string('note_id')->nullable();
            $table->string('note_ja')->nullable();
            $table->longText('body_id')->nullable();
            $table->longText('body_ja')->nullable();
            $table->string('image_url', 2048)->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
