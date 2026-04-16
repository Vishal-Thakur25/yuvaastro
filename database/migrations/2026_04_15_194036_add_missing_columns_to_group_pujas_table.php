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
        Schema::table('group_pujas', function (Blueprint $table) {
            $table->float('puja_price')->default(0)->after('puja_status');
            $table->string('zoom_link')->nullable()->after('puja_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_pujas', function (Blueprint $table) {
            //
        });
    }
};
