**create_المبيعات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold mb-4 text-emerald-600">إضافة مبيعات جديد</h1>

    <form id="create-sale-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="sale_name">اسم المبيعات</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="sale_name" type="text" placeholder="اسم المبيعات">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="sale_date">تاريخ المبيعات</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="sale_date" type="date" placeholder="تاريخ المبيعات">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="sale_amount">مبلغ المبيعات</label>
            <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="sale_amount" type="number" placeholder="مبلغ المبيعات">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="sale_status">حالة المبيعات</label>
            <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="sale_status">
                <option value="">اختر حالة المبيعات</option>
                <option value="active">نشط</option>
                <option value="inactive">غير نشط</option>
            </select>
        </div>

        <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">إضافة</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-sale-form').submit(function(e) {
            e.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: '../backend/المبيعات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_المبيعات.php';
                    } else {
                        alert('Error adding sale');
                    }
                }
            });
        });
    });
</script>

<?php
include 'footer.php';
?>


**backend/المبيعات.php**

<?php
// Check if form data is submitted
if (isset($_POST['sale_name']) && isset($_POST['sale_date']) && isset($_POST['sale_amount']) && isset($_POST['sale_status'])) {
    // Insert data into database
    $sale_name = $_POST['sale_name'];
    $sale_date = $_POST['sale_date'];
    $sale_amount = $_POST['sale_amount'];
    $sale_status = $_POST['sale_status'];

    // Database connection code here...

    // If data is inserted successfully, return 'success'
    echo 'success';
} else {
    // If form data is not submitted, return error message
    echo 'Error adding sale';
}
?>