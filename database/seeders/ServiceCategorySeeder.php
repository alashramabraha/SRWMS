<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electrical Maintenance',
                'description' => 'Electrical faults, wiring and lighting issues.'
            ],
            [
                'name' => 'Plumbing',
                'description' => 'Water supply, drainage and plumbing issues.'
            ],
            [
                'name' => 'Civil Maintenance',
                'description' => 'Building repairs, walls and structural maintenance.'
            ],
            [
                'name' => 'Road Maintenance',
                'description' => 'Road damage, potholes and pavement repairs.'
            ],
            [
                'name' => 'Sanitation',
                'description' => 'Cleaning, waste management and sanitation issues.'
            ],
            [
                'name' => 'General Maintenance',
                'description' => 'Other general maintenance requirements.'
            ],
        ];

        foreach ($categories as $category) {

            ServiceCategory::updateOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'is_active' => true
                ]
            );

        }
    }
}