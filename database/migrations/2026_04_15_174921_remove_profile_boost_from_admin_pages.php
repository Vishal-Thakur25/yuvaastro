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
        // Remove Profile Boost related menu items from the adminpages table
        // These are causing RouteNotFoundException because the routes have been disabled.
        DB::table('adminpages')->whereIn('route', ['profile-list', 'profileBoostHistory'])->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No easy way to reverse this without re-inserting specific historical data.
    }
};
