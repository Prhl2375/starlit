<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();
        return $this->render('home/index.html.twig', [
            'categories' => $categories
        ]);
    }

    #[Route('/category/create', name: 'category_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $name = $request->request->get('name');
        $slug = $request->request->get('slug');

        if ($name && $slug) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug($slug);

            $em->persist($category);
            $em->flush();

            $this->addFlash('success', 'Category created successfully.');
        }

        return $this->redirectToRoute('home');
    }

    #[Route('/category', name: 'category_create', methods: ['POST'])]
    public function store(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if($form->isSubmitted()){
            if(!$form->isValid()){
                return new Response((string)$form->getErrors(true, false), '422');
            }
            $em->persist($category);
            $em->flush();
            $this->addFlash('success', 'Category ' . $category->getName() . ' created.');
        }
        $referer = $request->headers->get('referer', $this->generateUrl('home'));
        return $this->redirect($referer);
    }

    #[Route('/category/{id}', name: 'category_update', methods: ['PUT'])]
    public function update(Category $category, Request $request, EntityManagerInterface $em): Response
    {
        $data = $request->request->all('category');
        $name = $data['name'] ?? null;
        $slug = $data['slug'] ?? null;

        if ($name && $slug) {
            $category->setName($name);
            $category->setSlug($slug);
            $em->flush();
            $this->addFlash('success', 'Category updated successfully.');
        } else {
            $this->addFlash('error', 'Name and slug are required.');
        }

        $referer = $request->headers->get('referer', $this->generateUrl('home'));
        return $this->redirect($referer);
    }

    #[Route('/category/{id}', name: 'category_delete', methods: ['DELETE'])]
    public function delete(Category $category, Request $request, EntityManagerInterface $em): Response
    {
        $em->remove($category);
        $em->flush();
        $this->addFlash('success', 'Category deleted successfully.');

        $referer = $request->headers->get('referer', $this->generateUrl('home'));
        return $this->redirect($referer);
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
