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
        Schema::create('customization___parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customization__categories_id')->constrained('customization__categories')->onDelete('cascade');
            $table->foreignId('customization__items_id')->constrained('customization__items')->onDelete('cascade');
            $table->string('parts_Name');
            $table->string('photo');
            $table->string('Preview_photo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customization___parts');
    }
};
