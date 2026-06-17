<?php
session_start();

/*
|--------------------------------------------------------------------------
| KONEKSI DATABASE
|--------------------------------------------------------------------------
*/

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

/*
|--------------------------------------------------------------------------
| PROSES LOGIN MULTIUSER
|--------------------------------------------------------------------------
*/

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM users 
         WHERE username='$username' 
         AND password='$password'"
    );

    if (!$query) {
        die("Query Error : " . mysqli_error($conn));
    }

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // LOGIN BERDASARKAN ROLE
        if ($data['role'] == "admin") {

            header("Location: admin.php");
            exit;

        } elseif ($data['role'] == "dosen") {

            header("Location: dosen.php");
            exit;

        } elseif ($data['role'] == "mahasiswa") {

            header("Location: mahasiswa.php");
            exit;
        }

    } else {

        $error = "Username atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEM KREDIT POIN MAHASISWA</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

       body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    /* GAMBAR BACKGROUND */
    background-image:url('gambar/bg.jpg');

    /* WARNA GRADIENT */
    background:
    linear-gradient(
        rgba(37,99,235,0.7),
        rgba(30,58,138,0.7)
    ),
    url('gambar/bg.jpg');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}
        
        .logo{
            width:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            margin-bottom:20px;
        }

        .login-box{
            width:400px;
            background:white;
            padding:35px;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        .login-box h2{
            text-align:center;
            color:#1e3a8a;
            margin-bottom:10px;
        }

        .login-box p{
            text-align:center;
            color:#666;
            margin-bottom:20px;
        }

        .input-group{
            margin-bottom:18px;
        }

        .input-group label{
            display:block;
            margin-bottom:7px;
            font-weight:bold;
        }

        .input-group input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
        }

        .input-group input:focus{
            border-color:#2563eb;
        }

        .btn-login{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#2563eb;
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-login:hover{
            background:#1d4ed8;
        }

        .error{
            background:#fee2e2;
            color:#b91c1c;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
            text-align:center;
        }

        .akun-demo{
            margin-top:20px;
            background:#f3f4f6;
            padding:15px;
            border-radius:10px;
        }

        .akun-demo h4{
            margin-bottom:10px;
            color:#1e3a8a;
        }

        .akun-demo p{
            text-align:left;
            margin-bottom:5px;
        }

    </style>

</head>
<body>

<div class="login-box">

   <div class="logo">
        <img src="gambar/logo.png" alt="Logo" width="100">
    </div>

    <h2>Sistem Kredit Poin Mahasiswa</h2>
    <p>POLITEKNIK LAMANDAU</p>

    <?php if($error != "") : ?>
        <div class="error">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" name="login" class="btn-login">
            Login
        </button>

    </form>

    </div>

</div>

</body>
</html>