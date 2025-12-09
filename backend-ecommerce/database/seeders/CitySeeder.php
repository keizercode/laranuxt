<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $apiKey = config('services.rajaongkir.key');
        $provinces = Province::all();

        foreach ($provinces as $province) {

            $response = Http::withHeaders([
                'key' => $apiKey,
            ])->get(
                'https://rajaongkir.komerce.id/api/v1/destination/city/' . $province->province_id
            );

            if (!$response->successful()) {
                dump("City API FAIL province {$province->province_id}");
                continue;
            }

            foreach ($response->json('data') as $city) {
                City::updateOrCreate(
                    ['city_id' => $city['id']],
                    [
                        'province_id' => $province->province_id,
                        'name'        => $city['name'],
                    ]
                );
            }
        }
    }
}
