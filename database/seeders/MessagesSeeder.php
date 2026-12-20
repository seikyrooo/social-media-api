<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        DB::table('messages')->insert([
            'sender_id' => 1,
            'receiver_id' => 2,
            'message' => $faker->sentence(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('messages')->insert([
            'sender_id' => 1,
            'receiver_id' => 3,
            'message' => $faker->sentence(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
