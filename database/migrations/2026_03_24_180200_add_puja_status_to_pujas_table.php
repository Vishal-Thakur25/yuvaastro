<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pujas', function (Blueprint $table) {
            // Add puja_status column, default 1 (active)
            $table->boolean('puja_status')->default(1)->after('puja_end_datetime');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pujas', function (Blueprint $table) {
            $table->dropColumn('puja_status');
        });
    }
};
?>
