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
        Schema::create('appointment_availabilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tailor_id'); // Foreign key for the tailor
            $table->string('day');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->integer('response_time')->default(1); // Response time in hours
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('tailor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_availabilities');
    }
};
