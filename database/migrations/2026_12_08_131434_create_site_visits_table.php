<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitor', 64);
            $table->string('visited_on', 10);
            $table->timestamps();

            $table->unique(['visitor', 'visited_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
