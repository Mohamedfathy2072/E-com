<?php

namespace Database\Seeders;

use App\Models\City;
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
        $countriesJson = file_get_contents(database_path('data/countries.json'));
        $countries = json_decode($countriesJson, true);

        foreach ($countries as $countryData) {
            Country::factory()->create([
                'name' => $countryData['name'],
                'iso3' => $countryData['iso3'],
                'iso2' => $countryData['iso2'],
                'numeric_code' => $countryData['numeric_code'],
                'phone_code' => $countryData['phone_code'],
            ]);
        }
    }
}
