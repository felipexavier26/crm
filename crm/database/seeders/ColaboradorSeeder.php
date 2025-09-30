<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Colaborador;
use Faker\Factory as Faker;

class ColaboradorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('colaboradores')->truncate();

        $faker = Faker::create('pt_BR');

        for ($i = 0; $i < 30; $i++) {
            Colaborador::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'phone' => $faker->numerify('(##) #####-####'),
            ]);
        }
    }
}