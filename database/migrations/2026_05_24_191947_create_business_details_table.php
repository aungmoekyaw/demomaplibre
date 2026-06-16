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
        Schema::create('business_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_types_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('name');

            $table->string('images')->nullable();

            $table->text('description')->nullable();

            $table->string('address')->nullable();

            $table->string('phone')->nullable();

            $table->geometry('location', subtype: 'point')->nullable();

            $table->spatialIndex('location');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_details');
    }
};
