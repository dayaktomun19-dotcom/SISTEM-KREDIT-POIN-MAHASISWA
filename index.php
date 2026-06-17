<?php
session_start();
include "config.php";

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users 
            WHERE username='$username' 
            AND password='$password'";

    $query = mysqli_query($conn, $sql);

    // CEK QUERY BERHASIL ATAU TIDAK
    if (!$query) {
        die("Query Error: " . mysqli_error($conn));
    }

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == "admin") {
            header("Location: admin.php");
        } elseif ($data['role'] == "dosen") {
            header("Location: dosen.php");
        } else {
            header("Location: mahasiswa.php");
        }

        exit;

    } else {
        $error = "Username atau password salah!";
    }
}
?>