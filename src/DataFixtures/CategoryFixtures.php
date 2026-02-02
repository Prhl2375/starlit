<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            ['name' => 'Tires', 'slug' => 'tires'],
            ['name' => 'Glass', 'slug' => 'glass'],
            ['name' => 'Doors', 'slug' => 'doors'],
            ['name' => 'Windows', 'slug' => 'windows'],
            ['name' => 'Books', 'slug' => 'books'],
        ];

        foreach ($categories as $data) {
            $category = new Category();
            $category->setName($data['name']);
            $category->setSlug($data['slug']);
            $manager->persist($category);
        }

        $manager->flush();
    }
}
