<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ColaboradorSeeder::class);

        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'tax_id' => '12345678000199',
                'trade_name' => 'test-123',
                'legal_name' => 'Test 123 Ltda',
                'password' => bcrypt('12345678'),
            ]
        );
    }
}
