<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $courses = [
            'BS Information Technology',
            'BS Computer Science',
            'BS Engineering',
            'BS Accountancy',
            'BS Nursing',
            'BS Education',
            'BS Psychology'
        ];

        $yearLevels = [
            '1st Year',
            '2nd Year',
            '3rd Year',
            '4th Year'
        ];

        for ($i = 0; $i < 10; $i++) {
            $firstName = $faker->firstName;
            $lastName = $faker->lastName;

            User::create([
                'name' => "$firstName $lastName", 
                'email' => strtolower($firstName . '.' . $lastName) . "@filamer.edu.ph",
                'phone_number' => $faker->numerify('09#########'),
                'course' => $faker->randomElement($courses),
                'year_level' => $faker->randomElement($yearLevels),
                'password' => Hash::make('password123'),
            ]);
        }
    }
}
