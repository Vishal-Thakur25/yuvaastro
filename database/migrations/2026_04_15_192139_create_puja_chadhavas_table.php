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
        Schema::create('puja_chadhavas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('puja_id');
            $table->string('chadhava_name');
            $table->float('chadhava_price')->default(0);
            $table->string('chadhava_image')->nullable();
            $table->boolean('isActive')->default(true);
            $table->timestamps();

            $table->foreign('puja_id')->references('id')->on('pujas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puja_chadhavas');
    }
};
