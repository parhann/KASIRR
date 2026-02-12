<?php
include '../connect/connect.php';

if(isset($_POST['register'])){

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // cek username
    $cek = mysqli_query($conn,"SELECT * FROM customer WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username sudah terdaftar');</script>";
    } else {

        mysqli_query($conn,"
          INSERT INTO customer (nama, alamat, no_hp, username, password)
          VALUES ('$nama','$alamat','$no_hp','$username','$password')
        ");

        echo "<script>alert('Register berhasil');location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<form method="post" class="bg-white p-6 rounded-xl shadow w-96">
  <h2 class="text-xl font-bold mb-4 text-center">Register</h2>

  <input name="nama" required
    class="w-full border p-2 rounded mb-3"
    placeholder="Nama Lengkap">

  <input name="alamat" required
    class="w-full border p-2 rounded mb-3"
    placeholder="Alamat">

  <input name="no_hp" required
    class="w-full border p-2 rounded mb-3"
    placeholder="No HP">

  <input name="username" required
    class="w-full border p-2 rounded mb-3"
    placeholder="Username">

  <input type="password" name="password" required
    class="w-full border p-2 rounded mb-4"
    placeholder="Password">

  <button name="register"
    class="w-full bg-pink-600 text-white py-2 rounded hover:bg-pink-700">
    Register
  </button>

  <p class="text-sm mt-3 text-center">
    Sudah punya akun?
    <a href="login.php" class="text-pink-600">Login</a>
  </p>
</form>

</body>
</html>
