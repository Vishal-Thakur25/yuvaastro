<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('systemflag')->insert([
            [
                'name' => 'donation_customer_name',
                'displayName' => 'Recent Donor Name',
                'value' => 'Rohan',
                'description' => 'Name to show on the announcement bar',
                'flagGroupId' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'donation_display_amount',
                'displayName' => 'Donated Amount',
                'value' => '1100',
                'description' => 'Amount to show on the announcement bar',
                'flagGroupId' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'donation_gst_percentage',
                'displayName' => 'GST Percentage',
                'value' => '18',
                'description' => 'GST percentage for donations',
                'flagGroupId' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'donation_chips',
                'displayName' => 'Donation Amount Chips',
                'value' => '10, 50, 100, 500, 1000',
                'description' => 'Presets for donation amounts',
                'flagGroupId' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('systemflag')->where('flagGroupId', 100)->delete();
    }
};
