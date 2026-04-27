<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 15 tables (meja 1-15)
        for ($i = 1; $i <= 15; $i++) {
            Table::create([
                'nomor_meja' => $i,
                'status' => 'available',
            ]);
        }
    }
}
