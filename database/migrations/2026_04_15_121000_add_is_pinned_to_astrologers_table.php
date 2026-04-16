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
        Schema::table('astrologers', function (Blueprint $col) {
            if (!Schema::hasColumn('astrologers', 'is_pinned')) {
                $col->boolean('is_pinned')->default(false)->after('isVerified');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('astrologers', function (Blueprint $col) {
            $col->dropColumn('is_pinned');
        });
    }
};
