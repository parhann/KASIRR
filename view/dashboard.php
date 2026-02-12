<?php
require_once '../connect/connect.php';

/* =======================
   DATA DASHBOARD
======================= */

// Total Produk
$qProduk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk");
$totalProduk = mysqli_fetch_assoc($qProduk)['total'];

// Total Customer (unik dari transaksi)
$qCustomer = mysqli_query($conn, "
    SELECT COUNT(DISTINCT nama_pelanggan) AS total 
    FROM transaksi
    WHERE nama_pelanggan IS NOT NULL
    AND nama_pelanggan != ''
");
$totalCustomer = mysqli_fetch_assoc($qCustomer)['total'];

// Transaksi Hari Ini
$qToday = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM transaksi 
    WHERE DATE(tanggal) = CURDATE()
");
$todayTransaksi = mysqli_fetch_assoc($qToday)['total'];

// Transaksi Bulan Ini
$qMonth = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM transaksi 
    WHERE MONTH(tanggal) = MONTH(CURDATE())
    AND YEAR(tanggal) = YEAR(CURDATE())
");
$monthTransaksi = mysqli_fetch_assoc($qMonth)['total'];

// Pendapatan Hari Ini
$qIncomeToday = mysqli_query($conn, "
    SELECT IFNULL(SUM(total),0) AS total 
    FROM transaksi 
    WHERE DATE(tanggal) = CURDATE()
");
$incomeToday = mysqli_fetch_assoc($qIncomeToday)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

<!-- SIDEBAR -->
<aside class="w-64 bg-white shadow-lg">
    <div class="p-4 border-b">
        <h2 class="text-lg font-bold text-blue-600">Kasir IQB4L</h2>
        <p class="text-sm text-gray-500">Welcome, Admin</p>
    </div>

    <div class="flex flex-col h-[85vh] bg-gray-200">
        <nav class="p-4 space-y-2">
            <a href="dashboard.php" class="block px-3 py-2 rounded-lg hover:bg-white text-gray-700">Dashboard</a>
            <a href="produk.php" class="block px-3 py-2 rounded-lg hover:bg-white text-gray-700">Produk</a>
            <a href="Datacustomer.php" class="block px-3 py-2 rounded-lg hover:bg-white text-gray-700">Customer</a>
            <a href="transaksi.php" class="block px-3 py-2 rounded-lg hover:bg-white text-gray-700">Transaksi</a>
        </nav>

        <a href="../auth/logout.php"
           class="mt-auto m-4 px-3 py-2 rounded-lg hover:bg-red-100 text-red-600">
           Logout
        </a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 p-6">

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

    <!-- Total Produk -->
    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">Total Produk</p>
        <h2 class="text-3xl font-bold text-blue-600 mt-2">
            <?= $totalProduk ?>
        </h2>
    </div>

    <!-- Total Customer -->
    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-cyan-500">
        <p class="text-sm text-gray-500">Pelanggan Keseluruhan</p>
        <h2 class="text-3xl font-bold text-cyan-600 mt-2">
            <?= $totalCustomer ?>
        </h2>
    </div>

    <!-- Transaksi Hari Ini -->
    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-indigo-400">
        <p class="text-sm text-gray-500">Transaksi Hari Ini</p>
        <h2 class="text-3xl font-bold text-indigo-500 mt-2">
            <?= $todayTransaksi ?>
        </h2>
    </div>

    <!-- Transaksi Bulan Ini -->
    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-indigo-300">
        <p class="text-sm text-gray-500">Transaksi Bulan Ini</p>
        <h2 class="text-3xl font-bold text-indigo-400 mt-2">
            <?= $monthTransaksi ?>
        </h2>
    </div>

    <!-- Pendapatan Hari Ini -->
    <div class="bg-white p-5 rounded-xl shadow border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
        <h2 class="text-3xl font-bold text-green-600 mt-2">
            Rp <?= number_format($incomeToday) ?>
        </h2>
    </div>

</div>

</main>
</div>

</body>
</html>
