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
        Schema::create('main_leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('enquiry_date');
            $table->string('consultant');
            $table->string('status');
            $table->string('destination_service')->nullable();
            $table->enum('client_type', ['TO', 'TA', 'B2B', 'D2C', 'MICE'])->nullable();
            $table->string('client_location')->nullable();
            $table->decimal('value', 12, 2)->nullable();
            $table->string('travel_dates')->nullable();
            $table->text('leading_notes')->nullable();
            $table->date('last_contact')->nullable();
            $table->string('lead_source')->nullable();
            $table->text('sub_note')->nullable();
            $table->integer('group_size')->nullable();
            $table->string('color_status')->default('white');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_leads');
    }
};
