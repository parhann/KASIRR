<?php
$conn = mysqli_connect("localhost", "root", "", "tes_kasir");
if (!$conn) {
  die("Koneksi gagal");
}

mysqli_begin_transaction($conn);

try {

  mysqli_query($conn, "DELETE FROM transaksi_detail");

  mysqli_query($conn, "DELETE FROM transaksi");

  mysqli_query($conn, "ALTER TABLE transaksi AUTO_INCREMENT = 1");
  mysqli_query($conn, "ALTER TABLE transaksi_detail AUTO_INCREMENT = 1");

  mysqli_commit($conn);

  header("Location: ../view/transaksi.php");
  exit;

} catch (Exception $e) {
  mysqli_rollback($conn);
  echo "Gagal hapus transaksi";
}
