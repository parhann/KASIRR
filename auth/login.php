<?php
session_start();
include '../connect/connect.php';

// kalau sudah login, langsung ke dashboard
if(isset($_SESSION['user_id'])){
    header("Location: ../view/dashboard.php");
    exit;
}

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM customer WHERE username='$username'");

    if(mysqli_num_rows($query) == 1){
        $data = mysqli_fetch_assoc($query);

        if(password_verify($password, $data['password'])){
            $_SESSION['user_id']  = $data['id'];
            $_SESSION['nama']     = $data['nama'];
            $_SESSION['username'] = $data['username'];

            header("Location: ../view/dashboard.php");
            exit;
        } else {
            echo "<script>alert('Password salah');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<form method="post" class="bg-white p-6 rounded-xl shadow w-80">
  <h2 class="text-xl font-bold mb-4 text-center">Login</h2>

  <input type="text" name="username" required
    class="w-full border p-2 rounded mb-3"
    placeholder="Username">

  <input type="password" name="password" required
    class="w-full border p-2 rounded mb-4"
    placeholder="Password">

  <button name="login"
    class="w-full bg-pink-600 text-white py-2 rounded hover:bg-pink-700">
    Login
  </button>

  <p class="text-sm mt-3 text-center">
    Belum punya akun?
    <a href="register.php" class="text-pink-600">Register</a>
  </p>
</form>

</body>
</html>
