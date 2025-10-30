<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create('ar_SA'); 

        return [
            'firstname' => $faker->firstName,
            'lastname'  => $faker->lastName,
            'job_title' => $faker->jobTitle,
            'bar_code'=> $faker->ean13,
            'phone'     => $faker->numerify('0#########'),
       
        ];
    }
}
