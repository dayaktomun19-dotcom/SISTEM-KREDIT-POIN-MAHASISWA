<?php
session_start();

/*
|--------------------------------------------------------------------------
| CEK LOGIN ADMIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

if ($_SESSION['role'] != "admin") {
    header("Location: index.php");
    exit;
}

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
| HITUNG DATA DASHBOARD
|--------------------------------------------------------------------------
*/

$totalMahasiswa = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='mahasiswa'")
);

$totalDosen = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='dosen'")
);

$totalAdmin = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='admin'")
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <style>

        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}

body{
    min-height:100vh;
    background:
    linear-gradient(rgba(15,23,42,.75), rgba(30,58,138,.75)),
    url('gambar/bg.jpg');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    color:#0f172a;
}

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    padding:25px 20px;
    background:rgba(15,23,42,.95);
    backdrop-filter:blur(12px);
    box-shadow:5px 0 25px rgba(0,0,0,.25);
}

.logo{
    display:flex;
    justify-content:center;
    margin-bottom:12px;
}

.logo img{
    width:95px;
    height:95px;
    object-fit:cover;
    border-radius:50%;
    border:4px solid #60a5fa;
    background:white;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:30px;
    letter-spacing:1px;
}

.sidebar a{
    display:block;
    color:#dbeafe;
    text-decoration:none;
    padding:13px 15px;
    margin-bottom:10px;
    border-radius:12px;
    transition:.3s;
    font-weight:600;
}

.sidebar a:hover,
.sidebar .btn-menu:hover{
    background:#2563eb;
    color:white;
    transform:translateX(6px);
}

.main{
    margin-left:260px;
    padding:35px;
}

.navbar{
    background:rgba(255,255,255,.95);
    padding:22px 28px;
    border-radius:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.navbar h1{
    color:#1e3a8a;
    font-size:28px;
}

.navbar p{
    color:#64748b;
    margin-top:5px;
}

.navbar strong{
    background:#eff6ff;
    color:#1e40af;
    padding:10px 15px;
    border-radius:12px;
}

.card-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:22px;
}

.card{
    background:linear-gradient(135deg,#ffffff,#eff6ff);
    padding:28px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    transition:.3s;
    border-left:6px solid #2563eb;
}

.card:hover{
    transform:translateY(-8px);
}

.card h2{
    font-size:46px;
    color:#2563eb;
    margin-bottom:8px;
}

.card p{
    color:#475569;
    font-size:18px;
    font-weight:600;
}

.table-box{
    margin-top:30px;
    background:rgba(255,255,255,.96);
    padding:25px;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.15);
    overflow-x:auto;
}

.table-box h2{
    color:#1e3a8a;
    margin-bottom:15px;
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:14px;
}

table th{
    background:#2563eb;
    color:white;
    padding:14px;
    text-align:left;
}

table td{
    padding:14px;
    border-bottom:1px solid #e5e7eb;
    color:#334155;
}

table tr:hover{
    background:#eff6ff;
}

.btn{
    display:inline-block;
    padding:11px 16px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:12px;
    transition:.3s;
    font-weight:600;
}

.btn:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

@media(max-width:768px){
    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

    .main{
        margin-left:0;
        padding:20px;
    }

    .navbar{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }
}

    </style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

     <div class="logo">
        <img src="gambar/logo.png" alt="Logo" width="100">
    </div>
    <h2>Admin</h2>

    <div class="menu">

    <a href="admin.php" class="btn-menu">
        Dashboard
    </a>

    <a href="datam.php" class="btn-menu">
        Data Mahasiswa
    </a>


    <a href="Data_kegiatan.php" class="btn-menu">
        Kredit Poin
    </a>

    <a href="kriteria.php" class="btn-menu">
        Kriteria
    </a>

     <a href="verifikasi_admin.php" class="btn-menu">
        Verifikasi
    </a>
    
    <a href="laporan.php" class="btn-menu">
        Laporan
    </a>

</div>
    <a href="logout.php">Logout</a>

</div>

<!-- MAIN -->
<div class="main">

    <!-- NAVBAR -->
    <div class="navbar">

        <div>
            <h1>POLITEKNIK LAMANDAU</h1>
            <p>Sistem Kredit Poin Mahasiswa</p>
        </div>

        <div>
            <strong>
                <?= $_SESSION['nama']; ?>
            </strong>
        </div>

    </div>

    <!-- CARD -->
    <div class="card-container">

        <div class="card">
            <h2><?= $totalMahasiswa; ?></h2>
            <p>Total Mahasiswa</p>
        </div>


        <div class="card">
            <h2><?= $totalAdmin; ?></h2>
            <p>Total Admin</p>
        </div>

    </div>

    <!-- TABEL -->
    <div class="table-box">

        <h2>Data User</h2>

        <table>

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
            </tr>

            <?php

            $no = 1;

            $query = mysqli_query($conn, "SELECT * FROM users");

            while($data = mysqli_fetch_assoc($query)) :

            ?>

            <tr>

                <td><?= $no++; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['username']; ?></td>
                <td><?= $data['role']; ?></td>

            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

</body>
</html>