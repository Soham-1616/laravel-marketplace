<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * Seed India -> Maharashtra -> major cities and local areas.
     */
    public function run(): void
    {
        $country = Country::updateOrCreate(
            ['code' => 'IN'],
            [
                'name' => 'India',
                'is_active' => true,
            ]
        );

        $state = State::updateOrCreate(
            [
                'country_id' => $country->id,
                'name' => 'Maharashtra',
            ],
            [
                'is_active' => true,
            ]
        );

        $citiesWithAreas = [
            'Pune' => [
                'Kothrud',
                'Hinjewadi',
                'Wakad',
                'Baner',
                'Viman Nagar',
                'Shivajinagar',
                'Hadapsar',
            ],
            'Mumbai' => [
                'Andheri West',
                'Bandra West',
                'Dadar',
                'Powai',
                'Thane West',
                'Borivali',
                'Malad',
            ],
            'Sangli' => [
                'Vishrambag',
                'Miraj',
                'Kupwad',
                'Madhavnagar',
                'Sangliwadi',
                'Market Yard',
            ],
            'Kolhapur' => [
                'Rajarampuri',
                'Tarabai Park',
                'Shahupuri',
                'Ruikar Colony',
                'Kasaba Bawada',
                'Nagala Park',
            ],
            'Satara' => [
                'Powai Naka',
                'Sadar Bazar',
                'Godoli',
                'Shahupuri',
                'Karanje',
                'MIDC Satara',
            ],
            'Ashta' => [
                'Ashta Bus Stand',
                'Shantinagar',
                'Vikasnagar',
                'Walwa Road',
                'Islampur Road',
                'Market Area',
            ],
        ];

        foreach ($citiesWithAreas as $cityName => $areas) {
            $city = City::updateOrCreate(
                [
                    'state_id' => $state->id,
                    'name' => $cityName,
                ],
                [
                    'slug' => Str::slug($cityName),
                    'is_active' => true,
                ]
            );

            foreach ($areas as $areaName) {
                Area::updateOrCreate(
                    [
                        'city_id' => $city->id,
                        'name' => $areaName,
                    ],
                    [
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
