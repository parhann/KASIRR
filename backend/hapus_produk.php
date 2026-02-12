<?php
require_once "../connect/connect.php";

if (!isset($_GET['id'])) {
    header("Location: ../view/customer.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
header("Location: ../view/produk.php?status=deleted");
exit;
