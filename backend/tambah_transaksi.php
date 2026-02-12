<?php
include '../connect/connect.php';
session_start();

$produk_data = mysqli_query($conn, "SELECT * FROM produk");

if(isset($_POST['tambah'])){
    $id_produk = $_POST['produk'];
    $qty       = $_POST['qty'];

    $cek = mysqli_fetch_assoc(mysqli_query($conn,"SELECT stock, nama_produk, harga FROM produk WHERE id=$id_produk"));
    if($qty > $cek['stock']){
        echo "<script>alert('Stock tidak cukup!');window.location='tambah_transaksi.php';</script>";
        exit;
    }

    $item = [
        'id_produk'=>$id_produk,
        'nama_produk'=>$cek['nama_produk'],
        'harga'=>$cek['harga'],
        'qty'=>$qty,
        'subtotal'=>$cek['harga']*$qty
    ];
    $_SESSION['cart'][] = $item;
}

if(isset($_POST['checkout'])){
    $nama   = $_POST['nama'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $total = 0;
    foreach($_SESSION['cart'] as $c) $total += $c['subtotal'];

    mysqli_query($conn,"INSERT INTO transaksi (nama_pelanggan,no_hp,alamat,total)
                        VALUES ('$nama','$no_hp','$alamat','$total')");
    $id_transaksi = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $c){
        mysqli_query($conn,"INSERT INTO transaksi_detail 
            (id_transaksi,id_produk,qty,harga,subtotal)
            VALUES ('$id_transaksi','".$c['id_produk']."','".$c['qty']."','".$c['harga']."','".$c['subtotal']."')");
        mysqli_query($conn,"UPDATE produk SET stock = stock - ".$c['qty']." WHERE id='".$c['id_produk']."'");
    }

    unset($_SESSION['cart']);
    header("Location: cetak_struk.php?id=$id_transaksi");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Transaksi</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <a href="../view/transaksi.php"
       class="text-sm text-gray-500 hover:text-pink-600">
      ← Kembali
    </a>
<h1 class="text-xl font-bold mb-4">Tambah Transaksi</h1>

<form method="POST" class="mb-4">
<div class="mb-3">
<label class="block text-sm">Nama Pelanggan</label>
<input type="text" name="nama" class="w-full border rounded px-3 py-2" required>
</div>
<div class="mb-3">
<label class="block text-sm">No HP</label>
<input type="text" name="no_hp" class="w-full border rounded px-3 py-2" required>
</div>
<div class="mb-3">
<label class="block text-sm">Alamat</label>
<textarea name="alamat" class="w-full border rounded px-3 py-2" required></textarea>
</div>

<div class="mb-3">
<label class="block text-sm">Produk</label>
<select name="produk" class="w-full border rounded px-3 py-2">
<?php while($p=mysqli_fetch_assoc($produk_data)){ ?>
<option value="<?= $p['id'] ?>"><?= $p['nama_produk'] ?> (Stock: <?= $p['stock'] ?>) - Rp <?= number_format($p['harga']) ?></option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label class="block text-sm">Qty</label>
<input type="number" name="qty" class="w-full border rounded px-3 py-2" required>
</div>

<button type="submit" name="tambah" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah Produk</button>
</form>

<?php if(!empty($_SESSION['cart'])): ?>
<div class="overflow-x-auto mb-4">
<table class="w-full border-collapse">
<thead>
<tr class="bg-gray-100 text-left">
<th class="border p-2">No</th><th class="Produk">Produk</th><th class="border p-2">Qty</th><th class="border p-2">Harga</th><th class="border p-2">Subtotal</th>
</tr>
</thead>
<tbody>
<?php $no=1;$total=0; foreach($_SESSION['cart'] as $c): $total+=$c['subtotal']; ?>
<tr>
<td class="border p-2"><?= $no++ ?></td>
<td class="border p-2"><?= $c['nama_produk'] ?></td>
<td class="border p-2"><?= $c['qty'] ?></td>
<td class="border p-2">Rp <?= number_format($c['harga']) ?></td>
<td class="border p-2">Rp <?= number_format($c['subtotal']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<div class="mb-4 text-right font-bold">Total: Rp <?= number_format($total) ?></div>

<form method="POST">
<input type="hidden" name="nama" value="<?= $_POST['nama'] ?? '' ?>">
<input type="hidden" name="no_hp" value="<?= $_POST['no_hp'] ?? '' ?>">
<input type="hidden" name="alamat" value="<?= $_POST['alamat'] ?? '' ?>">
<button type="submit" name="checkout" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Checkout & Cetak Struk</button>
</form>
<?php endif; ?>

</div>
</body>
</html>
