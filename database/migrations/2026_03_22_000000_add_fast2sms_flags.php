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
        // 1. Create a new flag group for Fast2SMS under ThirdPartyPackage (Group 6)
        $groupId = DB::table('flaggroup')->insertGetId([
            'flagGroupName' => 'Fast2SMS',
            'parentFlagGroupId' => 6,
            'displayOrder' => null,
            'isActive' => 1,
            'isDelete' => 0,
            'viewenable' => 1,
            'description' => 'Fast2SMS API Configuration',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Add system flags for Fast2SMS
        $flags = [
            [
                'valueType' => 'Text',
                'name' => 'fast2smsAuthKey',
                'value' => 'iZ9Y2I7kdlvICdfKwx2A9xoH6O8twMo5f6pbxrjr4YgOPOXU7Q00b4ZaKOeD',
                'isActive' => 1,
                'isDelete' => 0,
                'displayName' => 'Fast2SMS Auth Key',
                'flagGroupId' => $groupId,
                'description' => 'Fast2SMS Authorization Token',
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'valueType' => 'Text',
                'name' => 'fast2smsRoute',
                'value' => 'dlt',
                'isActive' => 1,
                'isDelete' => 0,
                'displayName' => 'Fast2SMS Route',
                'flagGroupId' => $groupId,
                'description' => 'Fast2SMS Route (e.g. otp, dlt)',
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'valueType' => 'Text',
                'name' => 'fast2smsSenderId',
                'value' => 'nopixe',
                'isActive' => 1,
                'isDelete' => 0,
                'displayName' => 'Fast2SMS Sender ID',
                'flagGroupId' => $groupId,
                'description' => 'Fast2SMS 6-digit Sender ID',
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'valueType' => 'Text',
                'name' => 'fast2smsTemplateId',
                'value' => '178945',
                'isActive' => 1,
                'isDelete' => 0,
                'displayName' => 'Fast2SMS Template ID',
                'flagGroupId' => $groupId,
                'description' => 'Fast2SMS Template ID for DLT',
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('systemflag')->insert($flags);

        // 3. Add or Update activeSmsGateway
        $existingGateway = DB::table('systemflag')->where('name', 'activeSmsGateway')->first();
        if ($existingGateway) {
            DB::table('systemflag')->where('name', 'activeSmsGateway')->update(['value' => 'fast2sms']);
        } else {
            DB::table('systemflag')->insert([
                'valueType' => 'Text',
                'name' => 'activeSmsGateway',
                'value' => 'fast2sms',
                'isActive' => 1,
                'isDelete' => 0,
                'displayName' => 'Active SMS Gateway',
                'flagGroupId' => 6, // General Third Party
                'description' => 'Set which SMS gateway is active (msg91, fast2sms, combirds)',
                'viewenable' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $groupId = DB::table('flaggroup')->where('flagGroupName', 'Fast2SMS')->value('id');
        if ($groupId) {
            DB::table('systemflag')->where('flagGroupId', $groupId)->delete();
            DB::table('flaggroup')->where('id', $groupId)->delete();
        }
    }
};
