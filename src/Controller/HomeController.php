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
    private const ITEMS_PER_PAGE = 5;

    #[Route('/', name: 'home')]
    public function index(Request $request, CategoryRepository $categoryRepository): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $limit = self::ITEMS_PER_PAGE;

        $categories = $categoryRepository->findPaginated($page, $limit);
        $total = $categoryRepository->countAll();
        $totalPages = (int) ceil($total / $limit);

        return $this->render('home/index.html.twig', [
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    #[Route('/category/create', name: 'category_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, CategoryRepository $categoryRepository): Response
    {
        $name = $request->request->get('name');
        $slug = $request->request->get('slug');

        if ($name && $slug) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug($slug);
            $category->setPosition($categoryRepository->getMaxPosition() + 1);

            $em->persist($category);
            $em->flush();

            $this->addFlash('success', 'Category created successfully.');
        }

        return $this->redirectToRoute('home');
    }

    #[Route('/category', name: 'category_store', methods: ['POST'])]
    public function store(Request $request, EntityManagerInterface $em, CategoryRepository $categoryRepository): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if($form->isSubmitted()){
            if(!$form->isValid()){
                return new Response((string)$form->getErrors(true, false), '422');
            }
            $category->setPosition($categoryRepository->getMaxPosition() + 1);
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

    #[Route('/category/{id}/move-up', name: 'category_move_up', methods: ['POST'])]
    public function moveUp(Category $category, Request $request, EntityManagerInterface $em, CategoryRepository $categoryRepository): Response
    {
        $previous = $categoryRepository->findPreviousByPosition($category->getPosition());

        if ($previous) {
            $currentPosition = $category->getPosition();
            $category->setPosition($previous->getPosition());
            $previous->setPosition($currentPosition);
            $em->flush();
        }

        $referer = $request->headers->get('referer', $this->generateUrl('home'));
        return $this->redirect($referer);
    }

    #[Route('/category/{id}/move-down', name: 'category_move_down', methods: ['POST'])]
    public function moveDown(Category $category, Request $request, EntityManagerInterface $em, CategoryRepository $categoryRepository): Response
    {
        $next = $categoryRepository->findNextByPosition($category->getPosition());

        if ($next) {
            $currentPosition = $category->getPosition();
            $category->setPosition($next->getPosition());
            $next->setPosition($currentPosition);
            $em->flush();
        }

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
