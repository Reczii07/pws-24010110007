<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districtsByCity = [
            '18.01' => [
                ['code' => '18.01.04', 'name' => 'Natar'],
                ['code' => '18.01.06', 'name' => 'Kalianda'],
            ],
            '18.02' => [
                ['code' => '18.02.04', 'name' => 'Gunung Sugih'],
                ['code' => '18.02.07', 'name' => 'Terbanggi Besar'],
            ],
            '18.71' => [
                ['code' => '18.71.01', 'name' => 'Kedaton'],
                ['code' => '18.71.05', 'name' => 'Tanjungkarang Pusat'],
            ],
            '18.72' => [
                ['code' => '18.72.01', 'name' => 'Metro Pusat'],
                ['code' => '18.72.02', 'name' => 'Metro Utara'],
            ],
        ];

        foreach ($districtsByCity as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create([
                    'city_id' => $city->id,
                    'code'    => $district['code'],
                    'name'    => $district['name'],
                ]);
            }
        }
    }
}