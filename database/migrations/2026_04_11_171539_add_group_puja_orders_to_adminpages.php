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
        DB::table('adminpages')->insert([
            'pageName' => 'Group Puja Orders',
            'pageGroup' => 63,
            'icon' => 'shopping-cart',
            'route' => 'group-puja-order-list',
            'displayOrder' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('adminpages')->where('route', 'group-puja-order-list')->delete();
    }
};
