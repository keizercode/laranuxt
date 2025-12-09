<?php

namespace App\Http\Controllers\Api\Web;

use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Http\Resources\RajaOngkirResource;

class RajaOngkirController extends Controller
{
    /**
     * getProvinces
     *
     * @return void
     */
    public function getProvinces()
    {
        //get all provinces
        $provinces = Province::all();

        //return with Api Resource
        return new RajaOngkirResource(true, 'List Data Provinces', $provinces);
    }

    /**
     * getCities
     *
     * @param  mixed $request
     * @return void
     */
    public function getCities(Request $request)
    {
        //get province name
        $province = Province::where('province_id', $request->province_id)->first();

        //get cities by province
        $cities = City::where('province_id', $request->province_id)->get();

        //return with Api Resource
        return new RajaOngkirResource(true, 'List Data City By Province : ' . $province->name . '', $cities);
    }

    /**
     * checkOngkir
     *
     * @param  mixed $request
     * @return void
     */
    public function checkOngkir(Request $request)
    {
        $response = Http::withHeaders([
            'key' => config('services.rajaongkir.key'),

        ])->asForm()->post('https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost', [
            'origin'      => $request->origin,
            'destination' => $request->destination,
            'weight'      => $request->weight,
            'courier'    => $request->courier,
        ]);

        // return new RajaOngkirResource(
        //     true,
        //     'List Data Biaya Ongkos Kirim: ' . $request->courier,
        //     $response['data'] // langsung ambil data[]
        // );

        if (!$response->successful()) {
            return response()->json([
                'error' => true,
                'msg' => 'API Komerce error',
                'raw' => $response->body()
            ], 500);
        }
        return response()->json([
            'success' => true,
            'data' => $response->json('data')
        ]);
    }

    public function districts(Request $request)
    {
        $response = Http::withHeaders([
            'key' => config('services.rajaongkir.key'),
        ])->get(
            'https://rajaongkir.komerce.id/api/v1/destination/district/' . $request->city_id
        );

        return response()->json([
            'success' => true,
            'data' => $response->json('data'),
        ]);
    }
}
