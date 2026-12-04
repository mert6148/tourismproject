<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_package_id')->constrained()->restrictOnDelete();
            $table->string('customer_name', 120);
            $table->string('email');
            $table->string('phone', 40)->nullable();
            $table->unsignedSmallInteger('guests');
            $table->date('preferred_departure_date')->nullable();
            $table->text('note')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
