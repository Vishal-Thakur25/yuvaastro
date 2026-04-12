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
        Schema::table('puja_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('group_puja_id')->nullable()->after('puja_id');
            $table->foreign('group_puja_id')->references('id')->on('group_pujas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('puja_orders', function (Blueprint $table) {
            $table->dropForeign(['group_puja_id']);
            $table->dropColumn('group_puja_id');
        });
    }
};
