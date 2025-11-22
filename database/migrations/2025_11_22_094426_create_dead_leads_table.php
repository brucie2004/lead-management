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
        Schema::create('dead_leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('enquiry_date');
            $table->string('consultant');
            $table->string('status');
            $table->text('client_feedback')->nullable();
            $table->string('destination_service')->nullable();
            $table->string('ticket')->nullable();
            $table->string('hotel')->nullable();
            $table->string('transportation')->nullable();
            $table->enum('client_type', ['TO', 'TA', 'B2B', 'D2C', 'MICE'])->nullable();
            $table->string('client_location')->nullable();
            $table->decimal('value', 12, 2)->nullable();
            $table->date('arrival_date')->nullable();
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->string('airlines')->nullable();
            $table->integer('booking_nights')->nullable();
            $table->string('arrival_flight_timings')->nullable();
            $table->string('travel_dates')->nullable();
            $table->text('leading_notes')->nullable();
            $table->string('status_detail')->nullable();
            $table->date('last_contact')->nullable();
            $table->string('lead_source')->nullable();
            $table->text('sub_note')->nullable();
            $table->integer('group_size')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dead_leads');
    }
};
