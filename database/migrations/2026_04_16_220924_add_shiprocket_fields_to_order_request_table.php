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
            $table->string('shiprocket_order_id')->nullable()->after('coupon_astrologer_id');
            $table->string('shiprocket_shipment_id')->nullable()->after('shiprocket_order_id');
            $table->string('awb_code')->nullable()->after('shiprocket_shipment_id');
            $table->string('courier_name')->nullable()->after('awb_code');
            $table->string('tracking_status')->nullable()->after('courier_name');
            $table->text('label_url')->nullable()->after('tracking_status');
            $table->text('tracking_url')->nullable()->after('label_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_request', function (Blueprint $table) {
            $table->dropColumn([
                'shiprocket_order_id',
                'shiprocket_shipment_id',
                'awb_code',
                'courier_name',
                'tracking_status',
                'label_url',
                'tracking_url'
            ]);
        });
    }
};
