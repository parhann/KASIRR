<?php
include '../connect/connect.php';

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['submit'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $id_kat   = $_POST['kategori'];
    $stock    = $_POST['stock'];
    $harga    = $_POST['harga'];

    mysqli_query($conn, "
        INSERT INTO produk (id_kategori, nama_produk, stock, harga)
        VALUES ('$id_kat', '$nama', '$stock', '$harga')
    ");

    header("Location: ../view/produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow">

    <a href="../view/produk.php"
       class="text-sm text-gray-500 hover:text-gray-700">
        ← Kembali
    </a>

    <h1 class="text-xl font-bold mb-4">Tambah Produk</h1>

    <form method="POST">

        <div class="mb-3">
            <label class="block text-sm mb-1">Nama Produk</label>
            <input type="text" name="nama" required
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-3">
            <label class="block text-sm mb-1">Kategori</label>
            <select name="kategori" required
                    class="w-full border rounded px-3 py-2">
                <option value="">-- Pilih Kategori --</option>
                <?php while ($k = mysqli_fetch_assoc($kategori)) : ?>
                    <option value="<?= $k['id']; ?>">
                        <?= htmlspecialchars($k['nama_kategori']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="block text-sm mb-1">Stock</label>
            <input type="number" name="stock" required
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-sm mb-1">Harga</label>
            <input type="number" name="harga" required
                   class="w-full border rounded px-3 py-2">
        </div>

        <button type="submit" name="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>

    </form>
</div>

</body>
</html>
