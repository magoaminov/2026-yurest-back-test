<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->uuid('table_uuid');
            $table->string('customer_name');
            $table->dateTime('date_time');
            $table->integer('guests');
            $table->string('status')->default('pending');
            $table->string('notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
