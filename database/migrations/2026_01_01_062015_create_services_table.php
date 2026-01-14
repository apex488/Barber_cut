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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('cetagory_id');
            $table->decimal('price');
            $table->decimal('duration');
            $table->unsignedBigInteger('stylish_id');
            $table->string('description');
            $table->foreign('cetagory_id')->references('id')->on('cetagories')->onDelete('cascade');
            $table->foreign('stylish_id')->references('id')->on('employees')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
