<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financing_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->decimal('income_usd', 15, 2)->nullable();
            $table->decimal('down_payment_usd', 15, 2)->nullable();
            $table->decimal('desired_price_usd', 15, 2)->nullable();
            $table->string('city_state_us')->nullable();
            $table->string('citizenship')->nullable();
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'responded', 'archived'])->default('pending');
            $table->text('admin_response')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financing_requests');
    }
};

