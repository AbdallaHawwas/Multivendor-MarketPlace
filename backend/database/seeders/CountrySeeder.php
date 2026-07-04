<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $egypt = Country::updateOrCreate(
            ['code' => 'EG'],
            [
                'name_en' => 'Egypt',
                'name_ar' => 'مصر',
                'is_active' => true,
            ],
        );

        $cities = [
            ['name_en' => 'Cairo', 'name_ar' => 'القاهرة', 'slug' => 'cairo'],
            ['name_en' => 'Alexandria', 'name_ar' => 'الإسكندرية', 'slug' => 'alexandria'],
            ['name_en' => 'Giza', 'name_ar' => 'الجيزة', 'slug' => 'giza'],
        ];

        foreach ($cities as $index => $city) {
            City::updateOrCreate(
                ['country_id' => $egypt->id, 'slug' => $city['slug']],
                [
                    'name_en' => $city['name_en'],
                    'name_ar' => $city['name_ar'],
                    'is_active' => true,
                ],
            );
        }
    }
}
