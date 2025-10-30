<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => '0',
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('0')
        ]);


       Member::factory()->count(10)->create();



        /*  la 1er methode******
      
      Member::create(
            [
                'firstname' => 'tess',
                'lastname' => 'hh',
                'job_title' => 'jjj',
                'phone' => '0555'
            ]
        );
        Member::create(
            [
                'firstname' => 'tessnim',
                'lastname' => 'had',
                'job_title' => 'hh',
                'phone' => '06'
            ]
        );
        Member::create(
            [
                'firstname' => 'houss',
                'lastname' => 'hh',
                'job_title' => 'kakak',
                'phone' => '0444'
            ]
        );

        Member::create(
            [
                'firstname' => 'afnae',
                'lastname' => 'telm',
                'job_title' => 'mama',
                'phone' => '06666'
            ]
        );*/

        /*   
        *****la 2eme methode(avec boucle) *****
        
        $workers = [
        ['firstname' => 'tess', 'lastname' => 'hh', 'job_title' => 'jjj', 'phone' => '0555'],
        ['firstname' => 'tessnim', 'lastname' => 'had', 'job_title' => 'hh', 'phone' => '06'],
        ['firstname' => 'houss', 'lastname' => 'hh', 'job_title' => 'kakak', 'phone' => '0444'],
        ['firstname' => 'afnae', 'lastname' => 'telm', 'job_title' => 'mama', 'phone' => '06666'],
    ];

    foreach ($workers as $worker) {
        Member::create($worker);
    }*/
    }
}
