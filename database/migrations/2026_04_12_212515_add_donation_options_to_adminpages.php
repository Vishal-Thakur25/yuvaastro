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
        $parentId = DB::table('adminpages')->where('pageName', 'Donation Management')->value('id');

        if ($parentId) {
            $pageId = DB::table('adminpages')->insertGetId([
                'pageName' => 'Donation Options',
                'pageGroup' => $parentId,
                'icon' => 'list',
                'route' => 'donation-options.index',
                'displayOrder' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('rolepages')->insert([
                'teamRoleId' => 1,
                'adminPageId' => $pageId,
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
        Schema::table('adminpages', function (Blueprint $table) {
            //
        });
    }
};
