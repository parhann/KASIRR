<?php
require_once '../connect/connect.php';
$data = mysqli_query($conn,"
  SELECT p.*, k.nama_kategori
  FROM produk p
  JOIN kategori k ON p.id_kategori = k.id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="flex min-h-screen bg-gray-100">
  <aside class="w-64 bg-white shadow-lg">
    <div class="p-4 border-b">
      <h2 class="text-lg font-bold text-blue-600">Kasir IQB4L</h2>
      <p class="text-sm text-gray-500">Welcome, Admin</p>
    </div>
    
<div class="flex flex-col h-172 w-64 bg-gray-200">
  
    <nav class="p-4 space-y-2">
      <a href="dashboard.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-100 text-gray-700">
        <span class="ml-2">Dashboard</span>
      </a>
      <a href="produk.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-100 text-gray-700">
        <span class="ml-2">Produk</span>
      </a>
      <a href="Datacustomer.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-100 text-gray-700">
        <span class="ml-2">Customer</span>
      </a>
      <a href="transaksi.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-blue-100 text-gray-700">
        <span class="ml-2">Transaksi</span>
      </a>
    </nav>

    <a href="../auth/logout.php"
      class="mt-auto m-4 flex items-center px-3 py-2 rounded-lg hover:bg-red-100 text-red-600">
      <span class="ml-2">Logout</span>
    </a>

  </div>

  </aside>
  <main class="flex-1 p-6">

  <div class="text-2xl font-bold mb-6">
    <a href="../backend/tambah_produk.php"
      class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
      + Tambah Produk
    </a>
  </div>

  <h1 class="text-2xl font-bold mb-6">Produk</h1>

<div class="bg-white p-4 rounded-lg shadow overflow-x-auto">
<table class="w-full border-collapse">
    <thead>
        <tr class="bg-gray-100 text-left">
            <th class="border p-2">No</th>
            <th class="border p-2">Nama</th>
            <th class="border p-2">Stock</th>
            <th class="border p-2">Harga</th>
            <th class="border p-2">Kategori</th>
            <th class="border p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td class="border p-2"><?= $no++ ?></td>
            <td class="border p-2"><?= $row['nama_produk'] ?></td>
            <td class="border p-2"><?= $row['stock'] ?></td>
            <td class="border p-2">Rp <?= number_format($row['harga']) ?></td>
            <td class="border p-2"><?= $row['nama_kategori'] ?></td>
            <td class="border p-2 space-x-2">
                <a href="../backend/edit_produk.php?id=<?= $row['id'] ?>"
                   class="text-blue-600 hover:underline">Edit</a>
                <a href="../backend/hapus_produk.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Hapus produk?')"
                   class="text-red-600 hover:underline">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>


</main>

</div>
</body>
</html>