<?php
require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if the user is an admin
if ($method === 'PUT' || $method === 'DELETE') {
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Get the input data
$input = json_decode(file_get_contents('php://input'), true);

// Validate the input data
if ($method === 'POST') {
    $requiredFields = ['name', 'price', 'quantity'];
    foreach ($requiredFields as $field) {
        if (!isset($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid request']);
            exit;
        }
    }
}

// Handle the request
if ($method === 'GET') {
    // Get all sales
    $stmt = $pdo->prepare('SELECT * FROM sales');
    $stmt->execute();
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($sales);
} elseif ($method === 'POST') {
    // Create a new sale
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'], FILTER_SANITIZE_NUMBER_FLOAT);
    $quantity = filter_var($input['quantity'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare('INSERT INTO sales (name, price, quantity) VALUES (:name, :price, :quantity)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Sale created successfully']);
} elseif ($method === 'GET') {
    // Get a sale by ID
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare('SELECT * FROM sales WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $sale = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($sale) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($sale);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Sale not found']);
    }
} elseif ($method === 'PUT') {
    // Update a sale
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'], FILTER_SANITIZE_NUMBER_FLOAT);
    $quantity = filter_var($input['quantity'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare('UPDATE sales SET name = :name, price = :price, quantity = :quantity WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Sale updated successfully']);
} elseif ($method === 'DELETE') {
    // Delete a sale
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare('DELETE FROM sales WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Sale deleted successfully']);
}