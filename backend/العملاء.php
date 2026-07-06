<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get user role
$userRole = $_SESSION['user_role'];

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input data
    $clientId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if user is admin
    if ($userRole !== 'admin' && $clientId) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM العملاء');

    // Execute query
    $stmt->execute();

    // Fetch results
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input data
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $email = filter_var($inputData['email'] ?? null, FILTER_SANITIZE_EMAIL);
    $phone = filter_var($inputData['phone'] ?? null, FILTER_SANITIZE_NUMBER_INT);

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO العملاء (name, email, phone) VALUES (:name, :email, :phone)');

    // Bind parameters
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);

    // Execute query
    if ($stmt->execute()) {
        // Return response
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Client created successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
        exit;
    }
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input data
    $clientId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $email = filter_var($inputData['email'] ?? null, FILTER_SANITIZE_EMAIL);
    $phone = filter_var($inputData['phone'] ?? null, FILTER_SANITIZE_NUMBER_INT);

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE العملاء SET name = :name, email = :email, phone = :phone WHERE id = :id');

    // Bind parameters
    $stmt->bindParam(':id', $clientId);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);

    // Execute query
    if ($stmt->execute()) {
        // Return response
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Client updated successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
        exit;
    }
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input data
    $clientId = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM العملاء WHERE id = :id');

    // Bind parameter
    $stmt->bindParam(':id', $clientId);

    // Execute query
    if ($stmt->execute()) {
        // Return response
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Client deleted successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
        exit;
    }
}