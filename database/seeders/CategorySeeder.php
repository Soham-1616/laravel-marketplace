<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed parent categories and subcategories for Products and Services.
     */
    public function run(): void
    {
        $categories = [
            // Product Categories
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'type_scope' => 'product',
                'icon' => 'bi-laptop',
                'children' => [
                    ['name' => 'Laptops & Computers', 'slug' => 'laptops-computers'],
                    ['name' => 'TV, Audio & Cameras', 'slug' => 'tv-audio-cameras'],
                    ['name' => 'Home Appliances', 'slug' => 'home-appliances'],
                    ['name' => 'Gaming & Consoles', 'slug' => 'gaming-consoles'],
                    ['name' => 'Computer Accessories', 'slug' => 'computer-accessories'],
                ],
            ],
            [
                'name' => 'Mobiles',
                'slug' => 'mobiles',
                'type_scope' => 'product',
                'icon' => 'bi-phone',
                'children' => [
                    ['name' => 'Smartphones', 'slug' => 'smartphones'],
                    ['name' => 'Tablets', 'slug' => 'tablets'],
                    ['name' => 'Mobile Accessories', 'slug' => 'mobile-accessories'],
                    ['name' => 'Smartwatches & Wearables', 'slug' => 'smartwatches-wearables'],
                ],
            ],
            [
                'name' => 'Vehicles',
                'slug' => 'vehicles',
                'type_scope' => 'product',
                'icon' => 'bi-car-front',
                'children' => [
                    ['name' => 'Cars', 'slug' => 'cars'],
                    ['name' => 'Motorcycles & Scooters', 'slug' => 'motorcycles-scooters'],
                    ['name' => 'Bicycles', 'slug' => 'bicycles'],
                    ['name' => 'Commercial Vehicles', 'slug' => 'commercial-vehicles'],
                    ['name' => 'Spare Parts & Accessories', 'slug' => 'vehicle-spare-parts'],
                ],
            ],
            [
                'name' => 'Furniture',
                'slug' => 'furniture',
                'type_scope' => 'product',
                'icon' => 'bi-lamp',
                'children' => [
                    ['name' => 'Sofa & Dining', 'slug' => 'sofa-dining'],
                    ['name' => 'Beds & Wardrobes', 'slug' => 'beds-wardrobes'],
                    ['name' => 'Office Furniture', 'slug' => 'office-furniture'],
                    ['name' => 'Home Decor', 'slug' => 'home-decor'],
                ],
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'type_scope' => 'product',
                'icon' => 'bi-bag',
                'children' => [
                    ['name' => "Men's Clothing & Footwear", 'slug' => 'mens-fashion'],
                    ['name' => "Women's Clothing & Footwear", 'slug' => 'womens-fashion'],
                    ['name' => "Kids' Wear", 'slug' => 'kids-fashion'],
                    ['name' => 'Watches & Bags', 'slug' => 'watches-bags'],
                ],
            ],
            [
                'name' => 'Books',
                'slug' => 'books',
                'type_scope' => 'product',
                'icon' => 'bi-book',
                'children' => [
                    ['name' => 'Academic & Textbooks', 'slug' => 'academic-textbooks'],
                    ['name' => 'Competitive Exam Books', 'slug' => 'competitive-exam-books'],
                    ['name' => 'Fiction & Non-Fiction', 'slug' => 'fiction-non-fiction'],
                    ['name' => 'Stationery & Study Material', 'slug' => 'stationery-study-material'],
                ],
            ],

            // Service Categories
            [
                'name' => 'Education',
                'slug' => 'education',
                'type_scope' => 'service',
                'icon' => 'bi-mortarboard',
                'children' => [
                    ['name' => 'Home Tuitions', 'slug' => 'home-tuitions'],
                    ['name' => 'Competitive Exam Coaching', 'slug' => 'competitive-exam-coaching'],
                    ['name' => 'IT & Coding Classes', 'slug' => 'it-coding-classes'],
                    ['name' => 'Language & Skill Training', 'slug' => 'language-skill-training'],
                ],
            ],
            [
                'name' => 'Home Services',
                'slug' => 'home-services',
                'type_scope' => 'service',
                'icon' => 'bi-house-gear',
                'children' => [
                    ['name' => 'Plumbing', 'slug' => 'plumbing'],
                    ['name' => 'Electrical Services', 'slug' => 'electrical-services'],
                    ['name' => 'Home Cleaning & Pest Control', 'slug' => 'home-cleaning-pest-control'],
                    ['name' => 'Painting & Carpentry', 'slug' => 'painting-carpentry'],
                    ['name' => 'Packers & Movers', 'slug' => 'packers-movers'],
                ],
            ],
            [
                'name' => 'Repair Services',
                'slug' => 'repair-services',
                'type_scope' => 'service',
                'icon' => 'bi-tools',
                'children' => [
                    ['name' => 'Mobile & Laptop Repair', 'slug' => 'mobile-laptop-repair'],
                    ['name' => 'AC & Appliance Repair', 'slug' => 'ac-appliance-repair'],
                    ['name' => 'Car & Bike Servicing', 'slug' => 'car-bike-servicing'],
                    ['name' => 'TV & Electronics Repair', 'slug' => 'tv-electronics-repair'],
                ],
            ],
            [
                'name' => 'Professional Services',
                'slug' => 'professional-services',
                'type_scope' => 'service',
                'icon' => 'bi-briefcase',
                'children' => [
                    ['name' => 'Web & Software Development', 'slug' => 'web-software-development'],
                    ['name' => 'Accounting & Tax Consulting', 'slug' => 'accounting-tax-consulting'],
                    ['name' => 'Legal & Documentation', 'slug' => 'legal-documentation'],
                    ['name' => 'Photography & Event Services', 'slug' => 'photography-event-services'],
                ],
            ],
        ];

        foreach ($categories as $parentIndex => $categoryData) {
            $parent = Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'parent_id' => null,
                    'name' => $categoryData['name'],
                    'type_scope' => $categoryData['type_scope'],
                    'icon' => $categoryData['icon'],
                    'sort_order' => $parentIndex + 1,
                    'is_active' => true,
                ]
            );

            foreach ($categoryData['children'] as $childIndex => $childData) {
                Category::updateOrCreate(
                    ['slug' => $childData['slug']],
                    [
                        'parent_id' => $parent->id,
                        'name' => $childData['name'],
                        'type_scope' => $categoryData['type_scope'],
                        'icon' => null,
                        'sort_order' => $childIndex + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
