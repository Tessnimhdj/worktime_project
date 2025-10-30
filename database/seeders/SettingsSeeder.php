<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'key' => 'site_title',
            'value' => 'عنوان ابتدائي',
        ]);

        Setting::create([
            'key' => 'normal_rate',
            'value' => '100',
        ]);

        Setting::create([
            'key' => 'night_rate',
            'value' => '200',
        ]);

        Setting::create([
            'key' => 'after_midnight_rate',
            'value' => '300',
        ]);
    }
}
