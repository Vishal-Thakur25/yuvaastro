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
        Schema::table('order_request', function (Blueprint $table) {
            $table->string('coupon_code')->nullable()->after('pro_recommend_id');
            $table->decimal('coupon_discount_amount', 10, 2)->default(0)->after('coupon_code');
            $table->unsignedBigInteger('coupon_astrologer_id')->nullable()->after('coupon_discount_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_request', function (Blueprint $table) {
            $table->dropColumn(['coupon_code', 'coupon_discount_amount', 'coupon_astrologer_id']);
        });
    }
};
