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
        if (Schema::hasTable('order_request')) {
            Schema::table('order_request', function (Blueprint $table) {
                if (!Schema::hasColumn('order_request', 'group_puja_id')) {
                    $table->string('group_puja_id')->nullable()->after('puja_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('order_request')) {
            Schema::table('order_request', function (Blueprint $table) {
                if (Schema::hasColumn('order_request', 'group_puja_id')) {
                    $table->dropColumn('group_puja_id');
                }
            });
        }
    }
};
