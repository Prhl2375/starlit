<?php

namespace App\Service;

use App\Repository\CategoryRepository;

class CategoriesService
{
    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function getHeaderCategories(): array
    {
        $categories = $this->categoryRepository->findAllOrderedByName();
        return $categories;
    }
}
