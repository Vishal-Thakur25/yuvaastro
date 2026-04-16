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
        // Add Shiprocket Group
        $groupId = DB::table('flaggroup')->insertGetId([
            'flagGroupName' => 'Shiprocket',
            'parentFlagGroupId' => 6, // ThirdPartyPackage
            'isActive' => 1,
            'isDelete' => 0,
            'viewenable' => 1,
            'description' => 'Shiprocket API and Logistic Configuration',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $flags = [
            [
                'name' => 'shiprocketEmail',
                'value' => 'YOUR_SHIPROCKET_EMAIL',
                'displayName' => 'Shiprocket Email',
                'description' => 'Email address used for Shiprocket login',
                'flagGroupId' => $groupId,
                'valueType' => 'Text',
                'isActive' => 1,
                'isDelete' => 0,
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'shiprocketPassword',
                'value' => 'YOUR_SHIPROCKET_PASSWORD',
                'displayName' => 'Shiprocket Password',
                'description' => 'Password used for Shiprocket login',
                'flagGroupId' => $groupId,
                'valueType' => 'Text',
                'isActive' => 1,
                'isDelete' => 0,
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'shiprocketPickupLocation',
                'value' => 'Primary',
                'displayName' => 'Shiprocket Pickup Location',
                'description' => 'Pickup location name configured in Shiprocket panel',
                'flagGroupId' => $groupId,
                'valueType' => 'Text',
                'isActive' => 1,
                'isDelete' => 0,
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('systemflag')->insert($flags);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $groupId = DB::table('flaggroup')->where('flagGroupName', 'Shiprocket')->value('id');
        if ($groupId) {
            DB::table('systemflag')->where('flagGroupId', $groupId)->delete();
            DB::table('flaggroup')->where('id', $groupId)->delete();
        }
    }
};
