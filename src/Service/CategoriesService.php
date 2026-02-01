<?php

namespace App\Service;

class CategoriesService
{
    public function getHeaderCategories(): array
    {
        // Dummy data - replace with database queries later
        return [
            [
                'id' => 1,
                'name' => 'Electronics',
                'slug' => 'electronics',
                'icon' => 'laptop',
            ],
            [
                'id' => 2,
                'name' => 'Clothing',
                'slug' => 'clothing',
                'icon' => 'shirt',
            ],
            [
                'id' => 3,
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'icon' => 'home',
            ],
            [
                'id' => 4,
                'name' => 'Sports',
                'slug' => 'sports',
                'icon' => 'trophy',
            ],
            [
                'id' => 5,
                'name' => 'Books',
                'slug' => 'books',
                'icon' => 'book',
            ],
        ];
    }
}
