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
        $id = DB::table('adminpages')->insertGetId([
            'pageName' => 'Product Subcategories',
            'pageGroup' => 4,
            'icon' => 'layers',
            'route' => 'productSubCategories',
            'displayOrder' => 4, // After Products
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Assign to Admin role (assuming 1 is admin)
        DB::table('rolepages')->insert([
            'teamRoleId' => 1,
            'adminPageId' => $id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $page = DB::table('adminpages')->where('route', 'productSubCategories')->first();
        if ($page) {
            DB::table('rolepages')->where('adminPageId', $page->id)->delete();
            DB::table('adminpages')->where('id', $page->id)->delete();
        }
    }
};
