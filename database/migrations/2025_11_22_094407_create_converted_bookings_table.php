<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('converted_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('month_of_travel')->nullable();
            $table->decimal('value_target', 12, 2)->nullable();
            $table->integer('probability')->nullable();
            $table->boolean('booked_confirmed')->default(false);
            $table->string('forecast')->nullable();
            $table->integer('number_of_pax')->nullable();
            $table->decimal('running_total_bookings', 12, 2)->nullable();
            $table->date('booking_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('converted_bookings');
    }
};
