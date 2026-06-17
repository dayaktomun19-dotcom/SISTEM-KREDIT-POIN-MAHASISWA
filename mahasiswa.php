
<?php

session_start();

/*
|--------------------------------------------------------------------------
| CEK LOGIN MAHASISWA
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['role'])) {
    header("Location:index.php");
    exit;
}

if ($_SESSION['role'] != "mahasiswa") {
    header("Location:index.php");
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
| AMBIL DATA MAHASISWA
|--------------------------------------------------------------------------
*/

$username = $_SESSION['username'];

$queryMahasiswa = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE username='$username'"
);

if (!$queryMahasiswa) {
    die("Query Error : " . mysqli_error($conn));
}

$dataMahasiswa = mysqli_fetch_assoc($queryMahasiswa);
$id_mahasiswa = $dataMahasiswa['id'];

/* Total kredit poin disetujui */
$queryTotalPoin = mysqli_query($conn, "
    SELECT SUM(poin) AS total_poin
    FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
    AND status='disetujui'
");

$dataTotalPoin = mysqli_fetch_assoc($queryTotalPoin);
$totalPoin = $dataTotalPoin['total_poin'] ?? 0;

/* Total kegiatan */
$queryTotalKegiatan = mysqli_query($conn, "
    SELECT COUNT(*) AS total_kegiatan
    FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
");

$dataTotalKegiatan = mysqli_fetch_assoc($queryTotalKegiatan);
$totalkegiatan = $dataTotalKegiatan['total_kegiatan'] ?? 0;

/* Total pengajuan disetujui */
$queryDisetujui = mysqli_query($conn, "
    SELECT COUNT(*) AS total_disetujui
    FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
    AND status='disetujui'
");

$dataDisetujui = mysqli_fetch_assoc($queryDisetujui);
$totalDisetujui = $dataDisetujui['total_disetujui'] ?? 0;
/*
|--------------------------------------------------------------------------
| DATA KREDIT POIN
|--------------------------------------------------------------------------
*/

$standarKegiatan = mysqli_query($conn, "
    SELECT * FROM kegiatan_poin
    ORDER BY kriteria ASC, nama_kegiatan ASC
");

if (!$standarKegiatan) {
    die("Query standar kegiatan error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>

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
        linear-gradient(rgba(15,23,42,.78), rgba(30,58,138,.78)),
        url('gambar/bg.jpg');
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    color:#0f172a;
}

.sidebar{
    width:260px;
    height:100vh;
    background:rgba(15,23,42,.95);
    position:fixed;
    left:0;
    top:0;
    padding:25px 20px;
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
}

.sidebar a{
    display:block;
    color:#dbeafe;
    text-decoration:none;
    padding:13px 15px;
    margin-bottom:10px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.sidebar a:hover{
    background:#2563eb;
    color:white;
    transform:translateX(6px);
}

.main{
    margin-left:260px;
    padding:35px;
}

.navbar{
    background:rgba(255,255,255,.96);
    padding:22px 28px;
    border-radius:22px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    box-shadow:0 14px 35px rgba(0,0,0,.18);
}

.navbar h1{
    color:#1e3a8a;
    font-size:30px;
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
    margin-bottom:30px;
}

.card{
    background:linear-gradient(135deg,#ffffff,#eff6ff);
    padding:28px;
    border-radius:22px;
    box-shadow:0 14px 35px rgba(0,0,0,.18);
    border-left:6px solid #2563eb;
    transition:.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card h2{
    color:#2563eb;
    font-size:42px;
    margin-bottom:8px;
}

.card p{
    color:#475569;
    font-weight:700;
}

.profile-box,
.table-box{
    background:rgba(255,255,255,.96);
    padding:28px;
    border-radius:24px;
    box-shadow:0 18px 45px rgba(0,0,0,.22);
    margin-bottom:30px;
    overflow-x:auto;
}

.profile-box h2,
.table-box h3{
    color:#1e3a8a;
    margin-bottom:18px;
}

table{
    width:100%;
    border-collapse:collapse;
    border-radius:16px;
    overflow:hidden;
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

table a{
    color:#2563eb;
    font-weight:700;
    text-decoration:none;
}

table a:hover{
    text-decoration:underline;
}

.btn{
    display:inline-block;
    padding:12px 16px;
    background:#16a34a;
    color:white;
    text-decoration:none;
    border-radius:12px;
    margin-top:15px;
    font-weight:700;
}

.btn:hover{
    background:#15803d;
}

.status{
    padding:7px 12px;
    border-radius:999px;
    color:white;
    font-size:13px;
    font-weight:700;
}

.success{
    background:#16a34a;
}

.warning{
    background:#f59e0b;
}

@media(max-width:768px){
    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

    .main{
        margin-left:0;
        padding:18px;
    }

    .navbar{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

    table{
        min-width:850px;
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
    <h2>Mahasiswa</h2>

    <a href="mahasiswa.php">Dashboard</a>
    <a href="kreditpoin_m.php">Kredit Poin</a>
    <a href="pengajuan_kredit.php">Pengajuan Kredit Poin</a>
    <a href="laporan_mahasiswa.php">Laporan</a>
    <a href="logout.php">Logout</a>

</div>

<!-- MAIN -->
<div class="main">

    <!-- NAVBAR -->
    <div class="navbar">

        <div>
            <h1>Mahasiswa</h1>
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
        <h2><?= $totalPoin; ?></h2>
        <p>Total Kredit Poin</p>
    </div>

    <div class="card">
        <h2><?= $totalkegiatan; ?></h2>
        <p>Total Kegiatan</p>
    </div>

    <div class="card">
        <h2><?= $totalDisetujui; ?></h2>
        <p>Pengajuan Disetujui</p>
    </div>

</div>

    <!-- PROFILE -->
    <div class="profile-box">

        <h2>Profil Mahasiswa</h2>

        <table>

            <tr>
                <td width="200">Nama</td>
                <td width="20">:</td>
                <td><?= $dataMahasiswa['nama']; ?></td>
            </tr>

            <tr>
                <td>Username</td>
                <td>:</td>
                <td><?= $dataMahasiswa['username']; ?></td>
            </tr>

            <tr>
                <td>Role</td>
                <td>:</td>
                <td><?= $dataMahasiswa['role']; ?></td>
            </tr>

        </table>

        
        </a>

    </div>

    <!-- TABLE -->
     
     <?php
$id_mahasiswa = $_SESSION['id'];

$queryPengajuan = mysqli_query($conn, "
    SELECT * FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
    ORDER BY id DESC
");

if (!$queryPengajuan) {
    die("Query pengajuan error: " . mysqli_error($conn));
}
?>
    <div class="table-box">

        <div class="card">
    <h2>Daftar Standar Kegiatan Kredit Poin</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Kriteria</th>
                <th>Poin</th>
                <th>Bukti Dukung</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($standarKegiatan)) { 
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_kegiatan']); ?></td>
                    <td><?= htmlspecialchars($row['kriteria']); ?></td>
                    <td><b><?= htmlspecialchars($row['poin']); ?></b></td>
                    <td><?= htmlspecialchars($row['bukti_dukung']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</div>

            <tr>
               
                    </span>
                </td>
            </tr>

            <tr>
                    </span>
                </td>
            </tr>

        </table>

    </div>

</div>

</body>
</html>
```
