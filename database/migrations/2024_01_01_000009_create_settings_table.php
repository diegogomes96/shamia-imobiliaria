<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('color_primary')->default('#12395D');
            $table->string('color_secondary')->default('#C0C0C0');
            $table->string('whatsapp')->nullable();
            $table->string('logo')->nullable();
            $table->json('texts')->nullable();
            $table->json('social_links')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

