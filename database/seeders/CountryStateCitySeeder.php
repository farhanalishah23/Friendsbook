<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Country;
use App\Models\State;
use App\Models\City;

class CountryStateCitySeeder extends Seeder
{
    public function run()
    {
        // Load all files
        $countries = json_decode(file_get_contents(base_path('storage/app/data/countries.json')), true);
        $states    = json_decode(file_get_contents(base_path('storage/app/data/states.json')), true);
        $cities    = json_decode(file_get_contents(base_path('storage/app/data/cities.json')), true);

        // Insert countries
        foreach ($countries as $countryData) {
            $country = Country::create([
                'id'   => $countryData['id'],
                'name' => $countryData['name'],
                'iso'  => $countryData['iso3'] ?? null,
            ]);
        }

        // Insert states
        foreach ($states as $stateData) {
            // Optional: skip if country_id not in DB
            if (!Country::find($stateData['country_id'])) continue;

            State::create([
                'id'         => $stateData['id'],
                'country_id' => $stateData['country_id'],
                'name'       => $stateData['name'],
            ]);
        }

        // Insert cities
        foreach ($cities as $cityData) {
            // Optional: skip if state_id not in DB
            if (!State::find($cityData['state_id'])) continue;

            City::create([
                'state_id' => $cityData['state_id'],
                'name'     => $cityData['name'],
            ]);
        }
    }
}
