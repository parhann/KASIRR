<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: auth/login.php");
    exit;
}
require_once "../connection/connection.php";

$data = json_decode(file_get_contents("php://input"), true);

mysqli_begin_transaction($conn);

try {

  $nama   = mysqli_real_escape_string($conn, $data['nama']);
  $hp     = mysqli_real_escape_string($conn, $data['hp']);
  $alamat = mysqli_real_escape_string($conn, $data['alamat']);

$cek = mysqli_query($conn,"
  SELECT id FROM kustomer WHERE no_hp='$no_hp'
");

if (mysqli_num_rows($cek) > 0) {
  $cust = mysqli_fetch_assoc($cek);
  $id_kustomer = $cust['id'];
} else {
  mysqli_query($conn,"
    INSERT INTO kustomer (nama, alamat, no_hp)
    VALUES ('$nama', '$alamat', '$no_hp')
  ");
  $id_kustomer = mysqli_insert_id($conn);
}

mysqli_query($conn,"
  INSERT INTO transaksi (tanggal, id_kustomer, total)
  VALUES (NOW(), $id_kustomer, $total)
");


  $total = (int)$data['total'];

  mysqli_query($conn, "
    INSERT INTO transaksi
    (tanggal, nama_pelanggan, no_hp, alamat, total)
    VALUES (NOW(), '$nama', '$hp', '$alamat', $total)
  ");

  $id_transaksi = mysqli_insert_id($conn);

  foreach ($data['cart'] as $c) {

    $id_produk = (int)$c['id'];
    $qty       = (int)$c['qty'];
    $harga     = (int)$c['harga'];
    $subtotal  = $harga * $qty;

    // 🔒 kunci stok
    $cekStok = mysqli_query($conn, "
      SELECT stok FROM produk WHERE id=$id_produk FOR UPDATE
    ");
    $stok = mysqli_fetch_assoc($cekStok)['stok'];

    if ($stok < $qty) {
      throw new Exception("Stok produk tidak cukup");
    }

    mysqli_query($conn, "
      INSERT INTO transaksi_detail
      (id_transaksi, id_produk, qty, harga, subtotal)
      VALUES
      ($id_transaksi, $id_produk, $qty, $harga, $subtotal)
    ");

    mysqli_query($conn, "
      UPDATE produk
      SET stok = stok - $qty
      WHERE id = $id_produk
    ");
  }

  mysqli_commit($conn);

  echo $id_transaksi;

} catch (Exception $e) {
  mysqli_rollback($conn);
  http_response_code(500);
  echo "ERROR: " . $e->getMessage();
}