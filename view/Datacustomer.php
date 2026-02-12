<?php
include '../connect/connect.php';

$data = mysqli_query($conn, "
SELECT 
    t.nama_pelanggan AS nama,
    t.no_hp,
    t.alamat,
    GROUP_CONCAT(p.nama_produk SEPARATOR ', ') AS nama_produk,
    t.total
FROM transaksi t
JOIN transaksi_detail td ON td.id_transaksi = t.id
JOIN produk p ON td.id_produk = p.id  
GROUP BY t.id
ORDER BY t.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
  <div class="flex min-h-screen bg-gray-300">
    
    <div class="flex min-h-screen bg-gray-100">
  <aside class="w-64 bg-white shadow-lg">
    <div class="p-4 border-b">
      <h2 class="text-lg font-bold text-blue-600">Kasir IQB4L</h2>
      <p class="text-sm text-gray-500">Welcome, Admin</p>
    </div>
  <div class="flex flex-col h-172 w-64 bg-gray-200">

    <nav class="p-4 space-y-2">
      <a href="dashboard.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Dashboard</span>
      </a>
      <a href="produk.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Produk</span>
      </a>
      <a href="Datacustomer.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Customer</span>
      </a>
      <a href="transaksi.php" class="flex items-center px-3 py-2 rounded-lg hover:bg-white text-gray-700">
        <span class="ml-2">Transaksi</span>
      </a>
    </nav>
       <a href="../auth/logout.php"
      class="mt-auto m-4 flex items-center px-3 py-2 rounded-lg hover:bg-red-100 text-red-600">
      <span class="ml-2">Logout</span>
    </a>  
</div>
  </aside>
</div>
  <main class="flex-1 p-6">

    <h1 class="text-2xl font-bold mb-6">Data Customer</h1>

    <div class="bg-white rounded-xl shadow p-4 overflow-x-auto">
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-100">
            <th class="border p-2">No</th>
            <th class="border p-2">Nama</th>
            <th class="border p-2">No HP</th>
            <th class="border p-2">Alamat</th>
            <th class="border p-2">Nama Produk</th>
            <th class="border p-2">Total Pembayaran</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
          <tr class="hover:bg-gray-50">
            <td class="border p-2"><?= $no++ ?></td>
            <td class="border p-2"><?= $row['nama'] ?></td>
            <td class="border p-2"><?= $row['no_hp'] ?></td>
            <td class="border p-2"><?= $row['alamat'] ?></td>
            <td class="border p-2"><?= $row['nama_produk'] ?></td>
            <td class="border p-2 font-semibold">
              Rp <?= number_format($row['total']) ?>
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
