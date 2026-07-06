<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المبيعات عبر الإنترنت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">نظام إدارة المبيعات عبر الإنترنت</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً <?= $_SESSION['username'] ?></h2>
            <p>إدارة المبيعات عبر الإنترنت بسهولة</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600"> المنتجات</h3>
                    <p id="product-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600"> المبيعات</h3>
                    <p id="sale-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600"> العملاء</h3>
                    <p id="customer-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">الرابط السريع</h2>
            <ul class="list-none">
                <li class="mb-2">
                    <a href="products.php" class="text-emerald-600 hover:text-teal-500"> المنتجات</a>
                </li>
                <li class="mb-2">
                    <a href="sales.php" class="text-emerald-600 hover:text-teal-500"> المبيعات</a>
                </li>
                <li class="mb-2">
                    <a href="customers.php" class="text-emerald-600 hover:text-teal-500"> العملاء</a>
                </li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.27.2/dist/axios.min.js"></script>
    <script>
        axios.get('api/stats.php')
            .then(response => {
                document.getElementById('product-count').innerText = response.data.product_count;
                document.getElementById('sale-count').innerText = response.data.sale_count;
                document.getElementById('customer-count').innerText = response.data.customer_count;
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via an API call to `api/stats.php`.

You will need to create a PHP file named `api/stats.php` to handle the API request and return the stats data. For example:


<?php
// api/stats.php

// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query database for stats
$query = "SELECT COUNT(*) as product_count, COUNT(*) as sale_count, COUNT(*) as customer_count FROM products, sales, customers";
$result = mysqli_query($conn, $query);

// Fetch stats data
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data['product_count'] = $row['product_count'];
    $data['sale_count'] = $row['sale_count'];
    $data['customer_count'] = $row['customer_count'];
}

// Close database connection
mysqli_close($conn);

// Return stats data as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>


This code assumes you have a database named `database` with tables named `products`, `sales`, and `customers`. You will need to modify the code to match your database schema and configuration.