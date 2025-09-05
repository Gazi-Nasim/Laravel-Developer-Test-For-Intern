<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            'Bangladesh',
            'Iran',
            'Pakistan',
            'Srilanka',
            'Afghanistan',
            'Nepal',
            'Bhutan',
            'Maldives',
            'China',
            'Japan',
        ];

        foreach ($countries as $country) {
            Country::create([
                'name' => $country,
            ]);
        }
    }
}
