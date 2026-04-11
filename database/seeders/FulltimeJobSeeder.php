<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminModel\FulltimeJob;

class FulltimeJobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs = [
            ['workName' => 'Yes'],
            ['workName' => 'No'],
            ['workName' => 'Self-employed'],
            ['workName' => 'Private Job'],
            ['workName' => 'Government Job'],
        ];

        foreach ($jobs as $job) {
            FulltimeJob::updateOrCreate(
                ['workName' => $job['workName']],
                $job
            );
        }
    }
}
