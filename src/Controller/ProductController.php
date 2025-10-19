<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ProductController extends AbstractController
{
    // Zadanie 1
    // Prosty endpoint: lista produktów
    // GET /api/products
    #[Route('/api/products', name: 'get_products', methods: ['GET'])]
    public function getProducts(): JsonResponse
    {
        $products = [
            ['id' => 1, 'name' => 'Keyboard', 'price' => 199.99],
            ['id' => 2, 'name' => 'Mouse',    'price' => 99.99],
            ['id' => 3, 'name' => 'Monitor',  'price' => 899.00],
        ];

        return $this->json($products);
    }

    // Zadanie 2
    // Dodatkowo (Zad. 3): 400 Bad Request, gdy id nie jest liczbą
    // GET /api/products/{id}
    #[Route('/api/products/{id}', name: 'get_product_by_id', methods: ['GET'])]
    public function getProductById(string $id): JsonResponse
    {
        // Kontrolowany błąd „złe dane wejściowe” (Zad. 3)
        if (!ctype_digit($id)) {
            return $this->json(['error' => 'Bad Request: id must be a number'], 400);
        }

        $intId = (int)$id;

        $products = [
            1 => ['id' => 1, 'name' => 'Keyboard', 'price' => 199.99],
            2 => ['id' => 2, 'name' => 'Mouse',    'price' => 99.99],
            3 => ['id' => 3, 'name' => 'Monitor',  'price' => 899.00],
        ];

        // 404 Not Found, gdy brak zasobu
        if (!isset($products[$intId])) {
            return $this->json(['error' => 'Not Found: product does not exist'], 404);
        }

        return $this->json($products[$intId]);
    }
}
