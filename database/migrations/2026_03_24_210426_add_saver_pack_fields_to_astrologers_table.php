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
        Schema::table('astrologers', function (Blueprint $table) {
            if (!Schema::hasColumn('astrologers', 'premium_pack_mins')) {
                $table->integer('premium_pack_mins')->default(30)->after('charge');
            }
            if (!Schema::hasColumn('astrologers', 'premium_pack_discount')) {
                $table->integer('premium_pack_discount')->default(10)->after('premium_pack_mins');
            }
            if (!Schema::hasColumn('astrologers', 'instant_pack_mins')) {
                $table->integer('instant_pack_mins')->default(15)->after('premium_pack_discount');
            }
            if (!Schema::hasColumn('astrologers', 'instant_pack_discount')) {
                $table->integer('instant_pack_discount')->default(5)->after('instant_pack_mins');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('astrologers', function (Blueprint $table) {
            $table->dropColumn([
                'premium_pack_mins',
                'premium_pack_discount',
                'instant_pack_mins',
                'instant_pack_discount'
            ]);
        });
    }
};
