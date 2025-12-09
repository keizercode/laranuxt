<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $apiKey = config('services.rajaongkir.key');
        $cities = City::all();

        foreach ($cities as $city) {
            $url = "https://rajaongkir.komerce.id/api/v1/destination/district/" . $city->city_id;

            $response = Http::withHeaders([
                'key' => $apiKey
            ])->get($url);

            $json = $response->json();

            if (!$response->successful() || empty($json['data'])) {
                dump("CITY {$city->city_id} FAIL", $json);
                continue;
            }

            foreach ($json['data'] as $district) {
                District::create([
                    'city_id'    => $city->id,
                    'district_id' => $district['id'],
                    'name'       => $district['name'],
                ]);
            }
        }
    }
}
