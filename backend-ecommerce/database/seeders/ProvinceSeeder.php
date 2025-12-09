<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $response = Http::withHeaders([
            'key' => config('services.rajaongkir.key'),
        ])->get('https://rajaongkir.komerce.id/api/v1/destination/province');

        if (!$response->successful()) {
            dump('Province API FAIL', $response->json());
            return;
        }

        foreach ($response->json('data') as $province) {
            Province::updateOrCreate(
                ['province_id' => $province['id']],
                ['name' => $province['name']]
            );
        }
    }
}
