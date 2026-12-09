<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'LAMPUNG')->firstOrFail();

        $cities = [
            ['code' => '18.01', 'name' => 'Kabupaten Lampung Selatan'],
            ['code' => '18.02', 'name' => 'Kabupaten Lampung Tengah'],
            ['code' => '18.71', 'name' => 'Kota Bandar Lampung'],
            ['code' => '18.72', 'name' => 'Kota Metro'],
        ];

        foreach ($cities as $city) {
            City::create([
                'province_id' => $province->id,
                'code'        => $city['code'],
                'name'        => $city['name'],
            ]);
        }
    }
}