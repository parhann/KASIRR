<?php
include '../connect/connect.php';

$id = intval($_GET['id']);

$trans = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM transaksi WHERE id = $id")
);

$detail = mysqli_query(
    $conn,
    "SELECT td.*, p.nama_produk
     FROM transaksi_detail td
     JOIN produk p ON td.id_produk = p.id
     WHERE td.id_transaksi = $id"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Transaksi</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<style>
@media print {
  body {
    background: white;
    padding: 0;
  }
}
</style>
</head>

<body class="bg-gray-100 p-4">

<div class="max-w-xs mx-auto mb-3 print:hidden">
  <a href="../view/transaksi.php"
     class="inline-block bg-gray-600 text-white px-4 py-2 rounded text-sm hover:bg-gray-700">
    ← Kembali
  </a>
</div>

<div class="max-w-xs mx-auto bg-white p-4 rounded shadow print:max-w-xs print:p-2">

  <div class="text-center mb-2">
    <h2 class="font-bold text-lg">Kasir IQB4L</h2>
    <p class="text-sm">Jl. Contoh No.123, Kota Contoh</p>
  </div>

  <div class="border-t border-dashed my-2"></div>

  <div class="text-sm mb-2">
    <p>
      <span class="font-semibold">Tanggal:</span>
      <?= date("d/m/Y H:i", strtotime($trans['tanggal'])) ?>
    </p>
    <p>
      <span class="font-semibold">Pelanggan:</span>
      <?= htmlspecialchars($trans['nama_pelanggan']) ?> |
      <?= htmlspecialchars($trans['no_hp']) ?>
    </p>
    <p>
      <span class="font-semibold">Alamat:</span>
      <?= htmlspecialchars($trans['alamat']) ?>
    </p>
  </div>

  <div class="border-t border-dashed my-2"></div>

  <table class="w-full text-sm">
    <thead>
      <tr class="border-b">
        <th class="text-left">No</th>
        <th class="text-left">Produk</th>
        <th class="text-center">Qty</th>
        <th class="text-right">Harga</th>
        <th class="text-right">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $total = 0;
      while ($row = mysqli_fetch_assoc($detail)):
        $total += $row['subtotal'];
      ?>
      <tr>
        <td class="py-1"><?= $no++ ?></td>
        <td class="py-1"><?= htmlspecialchars($row['nama_produk']) ?></td>
        <td class="text-center py-1"><?= $row['qty'] ?></td>
        <td class="text-right py-1">
          Rp <?= number_format($row['harga'], 0, ',', '.') ?>
        </td>
        <td class="text-right py-1">
          Rp <?= number_format($row['subtotal'], 0, ',', '.') ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="border-t border-dashed my-2"></div>

  <div class="flex justify-between font-bold text-sm mb-2">
    <span>Total</span>
    <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
  </div>

  <div class="border-t border-dashed my-2"></div>

  <div class="text-center text-sm">
    <p>Terima kasih atas kunjungan Anda</p>
    <p class="mt-1">— Struk Otomatis —</p>
  </div>

</div>

<script>
window.print();
</script>

</body>
</html>
