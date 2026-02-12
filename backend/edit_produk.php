<?php
include '../connect/connect.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$produk = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $nama     = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $stock    = $_POST['stock'];
    $harga    = $_POST['harga'];

    mysqli_query($conn, "
        UPDATE produk 
        SET nama_produk='$nama', id_kategori='$kategori', stock='$stock', harga='$harga'
        WHERE id=$id
    ");

    header("Location: ../view/produk.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4">Edit Produk</h1>

    <form method="POST">
        <div class="mb-3">
            <label class="block text-sm">Nama Produk</label>
            <input type="text" name="nama" required
                class="w-full border rounded px-3 py-2"
                value="<?= $produk['nama_produk'] ?>">
        </div>

        <div class="mb-3">
            <label class="block text-sm">Kategori</label>
            <select name="kategori" required class="w-full border rounded px-3 py-2">
                <option value="1" <?= $produk['id_kategori']==1?'selected':'' ?>>Makanan</option>
                <option value="2" <?= $produk['id_kategori']==2?'selected':'' ?>>Minuman</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="block text-sm">Stock</label>
            <input type="number" name="stock" required
                class="w-full border rounded px-3 py-2"
                value="<?= $produk['stock'] ?>">
        </div>

        <div class="mb-4">
            <label class="block text-sm">Harga</label>
            <input type="number" name="harga" required
                class="w-full border rounded px-3 py-2"
                value="<?= $produk['harga'] ?>">
        </div>

        <button type="submit" name="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update
        </button>
    </form>
</div>

</body>
</html>
