<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_campuses', function (Blueprint $table) {
            $table->id();
            $table->string('name_id');
            $table->string('name_ja')->nullable();
            $table->string('city_id')->nullable();
            $table->string('city_ja')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_campuses');
    }
};
