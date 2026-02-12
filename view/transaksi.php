<?php
$conn = mysqli_connect("localhost", "root", "", "tes_kasir");
if (!$conn) {
  die("Koneksi gagal");
}

$query = mysqli_query($conn, "
  SELECT
    t.tanggal,
    t.nama_pelanggan,
    t.total,
    p.nama_produk,
    td.qty
  FROM transaksi_detail td
  JOIN transaksi t ON td.id_transaksi = t.id
  JOIN produk p ON td.id_produk = p.id
  ORDER BY t.tanggal DESC, td.id ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Transaksi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>

<div class="flex min-h-screen bg-gray-100">

  <!-- SIDEBAR -->
  <aside class="w-64 bg-white shadow-lg">
    <div class="p-4 border-b">
      <h2 class="text-lg font-bold text-blue-600">Kasir IQB4L</h2>
      <p class="text-sm text-gray-500">Welcome, Admin</p>
    </div>
<div class="flex flex-col h-174 w-65 bg-gray-200">
    <nav class="p-4 space-y-2">
      <a href="dashboard.php" class="block px-3 py-2 rounded hover:bg-white text-gray-700">Dashboard</a>
      <a href="produk.php" class="block px-3 py-2 rounded hover:bg-white text-gray-700">Produk</a>
      <a href="Datacustomer.php" class="block px-3 py-2 rounded hover:bg-white text-gray-700">Customer</a>
      <a href="transaksi.php" class="block px-3 py-2 rounded hover:bg-white text-gray-700 font-semibold">Transaksi</a>
    </nav>
        <a href="../auth/logout.php"
      class="mt-auto m-4 flex items-center px-3 py-2 rounded-lg hover:bg-red-100 text-red-600">
      <span class="ml-2">Logout</span>
    </a>
  </div>
  </aside>
  <main class="flex-1 p-6">

    <div class="mb-4 flex gap-2">
      <a href="../backend/tambah_transaksi.php"
         class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-600">
        + Tambah Transaksi
      </a>

      <a href="../backend/hapus_semua_transaksi.php"
         onclick="return confirm('Yakin hapus SEMUA riwayat transaksi?')"
         class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-600">
        🗑 Hapus Semua Transaksi
      </a>
    </div>

    <h1 class="text-2xl font-bold mb-6">Data Transaksi</h1>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-3">No</th>
            <th class="px-4 py-3">Nama Pelanggan</th>
            <th class="px-4 py-3">Tanggal</th>
            <th class="px-4 py-3">Produk</th>
            <th class="px-4 py-3 text-center">Qty</th>
            <th class="px-4 py-3 text-right">Total</th>
          </tr>
        </thead>

        <tbody class="divide-y">
          <?php if (mysqli_num_rows($query) > 0): ?>
            <?php $no=1; while($row=mysqli_fetch_assoc($query)): ?>
            <tr class="hover:bg-gray-50">
              <td class="px-4 py-3"><?= $no++ ?></td>
              <td class="px-4 py-3 font-medium"><?= $row['nama_pelanggan'] ?></td>
              <td class="px-4 py-3"><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
              <td class="px-4 py-3"><?= $row['nama_produk'] ?></td>
              <td class="px-4 py-3 text-center"><?= $row['qty'] ?></td>
              <td class="px-4 py-3 text-right font-semibold text-green-600">
                Rp <?= number_format($row['total'], 0, ',', '.') ?>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center py-6 text-gray-500">
                Belum ada transaksi
              </td>
            </tr>
          <?php endif; ?>
        </tbody>

      </table>
    </div>

  </main>
</div>

</body>
</html>
