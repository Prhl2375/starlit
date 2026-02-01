<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'featured_products' => [
                ['name' => 'Laptop Pro', 'price' => 1299],
                ['name' => 'Wireless Headphones', 'price' => 199],
                ['name' => 'Smart Watch', 'price' => 349],
            ],
        ]);
    }

    #[Route('/category/{slug}', name: 'category')]
    public function category(string $slug): Response
    {
        return $this->render('home/category.html.twig', [
            'active_category' => $slug,
            'category_name' => ucwords(str_replace('-', ' ', $slug)),
        ]);
    }
}
