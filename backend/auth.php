<?php
// Start the session to handle user authentication
session_start();

// Import the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating their status
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Handle login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Username and password are required'));
        exit;
    }

    // Prepare the SQL query to select the user
    $stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->bindParam(':username', $_POST['username']);
    $stmt->execute();

    // Fetch the user data
    $user = $stmt->fetch();

    // Check if the user exists and the password is correct
    if ($user && password_verify($_POST['password'], $user['password'])) {
        // If the password is correct, log the user in and return a JSON response
        $_SESSION['user_id'] = $user['id'];
        echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    } else {
        // If the password is incorrect, return an error message
        echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
    }
    exit;
}

// Handle registration request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        echo json_encode(array('status' => 'error', 'message' => 'Username, email, password, and confirm password are required'));
        exit;
    }

    // Check if the password and confirm password match
    if ($_POST['password'] != $_POST['confirm_password']) {
        echo json_encode(array('status' => 'error', 'message' => 'Passwords do not match'));
        exit;
    }

    // Prepare the SQL query to insert the new user
    $stmt = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
    $stmt->bindParam(':username', $_POST['username']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':password', password_hash($_POST['password'], PASSWORD_DEFAULT));
    $stmt->execute();

    // Check if the user was inserted successfully
    if ($stmt->rowCount() == 1) {
        // If the user was inserted, return a JSON response
        echo json_encode(array('status' => 'registered'));
    } else {
        // If the user was not inserted, return an error message
        echo json_encode(array('status' => 'error', 'message' => 'Registration failed'));
    }
    exit;
}

// Handle logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    echo json_encode(array('status' => 'logged_out'));
    exit;
}

// If no action is specified, return a JSON response indicating the user is not logged in
echo json_encode(array('status' => 'not_logged_in'));
exit;