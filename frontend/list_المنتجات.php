**list_المنتجات.php**

<?php
// Session validation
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
    <title>المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header .logo {
            font-size: 1.5rem;
            font-weight: bold;
            margin-right: 1rem;
        }
        .header .logout {
            float: right;
            margin-top: 0.5rem;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 0.5rem;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            width: 50%;
            padding: 0.5rem;
            border: 1px solid #ccc;
            border-radius: 0.25rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 0.5rem;
            border: none;
            border-radius: 0.25rem;
        }
        .search-bar button[type="submit"] {
            background-color: #1a1d23;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            cursor: pointer;
        }
        .search-bar button[type="submit"]:hover {
            background-color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="header">
        <span class="logo">المنتجات</span>
        <span class="username">مرحباً, <?php echo $_SESSION['username']; ?></span>
        <button class="logout" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="container mx-auto p-4">
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_المنتجات.php'">إضافة منتج جديد</button>
        <div class="search-bar mt-4">
            <input type="search" id="search-input" placeholder="بحث...">
            <button type="submit" id="search-button">بحث</button>
        </div>
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>وصف المنتج</th>
                    <th>سعر المنتج</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table records will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const searchButton = document.getElementById('search-button');
        const tableBody = document.getElementById('table-body');

        searchButton.addEventListener('click', async () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                const response = await fetch('../backend/المنتجات.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                });
                const data = await response.json();
                populateTable(data);
            } else {
                const response = await fetch('../backend/المنتجات.php', {
                    method: 'GET'
                });
                const data = await response.json();
                populateTable(data);
            }
        });

        async function populateTable(data) {
            tableBody.innerHTML = '';
            data.forEach((record) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.اسم_المنتج}</td>
                    <td>${record.وصف_المنتج}</td>
                    <td>${record.سعر_المنتج}</td>
                    <td>
                        <a href="edit_المنتجات.php?id=${record.id}" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تعديل</a>
                        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        async function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
                const response = await fetch('../backend/المنتجات.php', {
                    method: 'DELETE',
                    params: { id }
                });
                if (response.ok) {
                    alert('تم حذف المنتج بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف المنتج');
                }
            }
        }
    </script>
</body>
</html>

**backend/المنتجات.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
$search = $_GET['search'] ?? '';

// SQL query
$query = "SELECT * FROM products";
if ($search) {
    $query .= " WHERE اسم_المنتج LIKE '%$search%' OR وصف_المنتج LIKE '%$search%'";
}
$result = $conn->query($query);

// Fetch data
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// JSON encode data
echo json_encode($data);

// Delete record
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'];
    $query = "DELETE FROM products WHERE id = '$id'";
    $conn->query($query);
    echo 'Record deleted successfully';
}

// Close connection
$conn->close();
?>