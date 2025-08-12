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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tailor_id')->constrained('users')->onDelete('cascade');
            $table->string('subject');
            $table->integer('Customization_Item_Id');
            $table->text('DesignPreference');
            $table->string('FabriTtype')->nullable();
            $table->string('Quantity')->nullable();
            $table->string('Age')->nullable();
            $table->string('file')->nullable();
            $table->text('feedback')->nullable();
            $table->enum('status', ['Reject', 'in_progress', 'Accept'])->default('in_progress');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
