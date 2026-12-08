<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_id');
            $table->string('title_ja')->nullable();
            $table->text('excerpt_id')->nullable();
            $table->text('excerpt_ja')->nullable();
            $table->longText('body_id')->nullable();
            $table->longText('body_ja')->nullable();
            $table->string('image_url', 2048)->nullable();
            $table->date('published_at');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
