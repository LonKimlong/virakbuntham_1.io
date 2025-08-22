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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('from_city');             // can be a city name or foreign key
            $table->string('to_city');               // same here
            $table->date('travel_date');             // proper date format (YYYY-MM-DD)
            $table->json('seats');                   // store multiple seats as JSON
            $table->json('passengers');              // store passenger info as JSON
            $table->decimal('amount', 10, 2);        // money value
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
