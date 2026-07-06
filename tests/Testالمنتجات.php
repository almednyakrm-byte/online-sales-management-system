<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\ProductsController;
use App\Repository\ProductsRepository;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class Testالمنتجات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;
    private $session;
    private $serializer;
    private $validator;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(ProductsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->session = $this->createMock(SessionInterface::class);
        $this->serializer = $this->createMock(SerializerInterface::class);
        $this->validator = $this->createMock(ValidatorInterface::class);

        $this->controller = new ProductsController(
            $this->repository,
            $this->entityManager,
            $this->request,
            $this->session,
            $this->serializer,
            $this->validator
        );
    }

    public function testGetAllProducts()
    {
        $products = [
            new Product(),
            new Product(),
            new Product(),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($products);

        $response = $this->controller->getAllProducts();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetProductById()
    {
        $product = new Product();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($product);

        $response = $this->controller->getProductById(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateProduct()
    {
        $product = new Product();

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($product);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Product Name', 'price' => 10.99]);

        $response = $this->controller->createProduct();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateProduct()
    {
        $product = new Product();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($product);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($product);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Updated Product Name', 'price' => 11.99]);

        $response = $this->controller->updateProduct(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteProduct()
    {
        $product = new Product();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($product);

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($product);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->deleteProduct(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'المنتجات' module. It uses mocked PDO statements to simulate database interactions. The tests verify that the controller returns the correct HTTP status codes and response types for each operation.