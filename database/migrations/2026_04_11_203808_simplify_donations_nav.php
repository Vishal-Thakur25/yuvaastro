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
        // 1. Cleanup all existing donation routes to start fresh
        $routes = ['donation.transactions', 'announcement.bar'];
        $ids = DB::table('adminpages')->whereIn('route', $routes)->pluck('id');
        DB::table('rolepages')->whereIn('adminPageId', $ids)->delete();
        DB::table('adminpages')->whereIn('id', $ids)->delete();

        // 2. Add 'Donations' as a TOP LEVEL menu (pageGroup = null)
        $donationParentId = DB::table('adminpages')->insertGetId([
            'pageName' => 'Donation Management',
            'pageGroup' => null,
            'icon' => 'indian-rupee',
            'route' => null,
            'displayOrder' => 12, // After Earning
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Add Sub-menus
        $donationId = DB::table('adminpages')->insertGetId([
            'pageName' => 'Donation Transactions',
            'pageGroup' => $donationParentId,
            'icon' => 'indian-rupee',
            'route' => 'donation.transactions',
            'displayOrder' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $settingsId = DB::table('adminpages')->insertGetId([
            'pageName' => 'Donation Settings',
            'pageGroup' => $donationParentId,
            'icon' => 'settings',
            'route' => 'announcement.bar',
            'displayOrder' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Give permission to Role 1 (General Admin)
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
        //
    }
};
