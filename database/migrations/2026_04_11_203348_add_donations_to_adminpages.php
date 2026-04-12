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
        // 1. Add 'Donation Transactions' under 'Earning' (Group ID 17)
        $donationId = DB::table('adminpages')->insertGetId([
            'pageName' => 'Donation Transactions',
            'pageGroup' => 17,
            'icon' => 'indian-rupee',
            'route' => 'donation.transactions',
            'displayOrder' => 15,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Add 'Donation Settings' under 'Earning'
        $settingsId = DB::table('adminpages')->insertGetId([
            'pageName' => 'Donation Settings',
            'pageGroup' => 17,
            'icon' => 'settings',
            'route' => 'announcement.bar',
            'displayOrder' => 16,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Give permission to the 'Admin' role (Role ID 1)
        DB::table('rolepages')->insert([
            ['teamRoleId' => 1, 'adminPageId' => $donationId, 'created_at' => now(), 'updated_at' => now()],
            ['teamRoleId' => 1, 'adminPageId' => $settingsId, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $ids = DB::table('adminpages')->whereIn('route', ['donation.transactions', 'announcement.bar'])->pluck('id');
        
        DB::table('rolepages')->whereIn('adminPageId', $ids)->delete();
        DB::table('adminpages')->whereIn('id', $ids)->delete();
    }
};
