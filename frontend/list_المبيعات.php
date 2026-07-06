**list_المبيعات.php**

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
    <title>المبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008E77;
        }
        .teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="mr-2"><?= $_SESSION['username'] ?></span>
                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">المبيعات</h1>
        <div class="flex justify-between items-center mb-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_المبيعات.php'">إضافة جديد</button>
            <input type="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="بحث" id="search">
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 px-4 py-2">الاسم</th>
                    <th class="border border-gray-300 px-4 py-2">الوصف</th>
                    <th class="border border-gray-300 px-4 py-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>

    <script>
        const searchInput = document.getElementById('search');
        const recordsTable = document.getElementById('records');

        searchInput.addEventListener('input', async () => {
            const searchQuery = searchInput.value.trim();
            const response = await fetch(`../backend/المبيعات.php?search=${searchQuery}`);
            const data = await response.json();
            recordsTable.innerHTML = '';
            data.forEach((record) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="border border-gray-300 px-4 py-2">${record.اسم}</td>
                    <td class="border border-gray-300 px-4 py-2">${record.وصف}</td>
                    <td class="border border-gray-300 px-4 py-2">
                        <a href="edit_المبيعات.php?id=${record.id}" class="text-teal-500 hover:text-teal-700">تعديل</a>
                        <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                recordsTable.appendChild(row);
            });
        });

        async function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                const response = await fetch(`../backend/المبيعات.php?id=${id}`, { method: 'DELETE' });
                if (response.ok) {
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف السجل');
                }
            }
        }

        searchInput.focus();
        searchInput.value = '';
        const response = await fetch('../backend/المبيعات.php');
        const data = await response.json();
        data.forEach((record) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="border border-gray-300 px-4 py-2">${record.اسم}</td>
                <td class="border border-gray-300 px-4 py-2">${record.وصف}</td>
                <td class="border border-gray-300 px-4 py-2">
                    <a href="edit_المبيعات.php?id=${record.id}" class="text-teal-500 hover:text-teal-700">تعديل</a>
                    <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                </td>
            `;
            recordsTable.appendChild(row);
        });
    </script>
</body>
</html>

**backend/المبيعات.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
$searchQuery = $_GET['search'] ?? '';

// SQL query
$sql = "SELECT * FROM المبيعات";
if ($searchQuery) {
    $sql .= " WHERE اسم LIKE '%$searchQuery%'";
}

// Execute query
$result = $conn->query($sql);

// Fetch data
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// JSON encode data
echo json_encode($data);

// Close connection
$conn->close();
?>

Note: This code assumes you have a database table named `المبيعات` with columns `id`, `اسم`, and `وصف`. You should replace the database connection credentials and table name with your actual values.