<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

if (!isset($_SESSION['id']) || $_SESSION['role'] != "mahasiswa") {
    echo "<script>
        alert('Silakan login sebagai mahasiswa');
        window.location='index.php';
    </script>";
    exit;
}

$id_mahasiswa = $_SESSION['id'];

$queryMahasiswa = mysqli_query($conn, "
    SELECT * FROM users
    WHERE id='$id_mahasiswa'
    AND role='mahasiswa'
");

$dataMahasiswa = mysqli_fetch_assoc($queryMahasiswa);

$queryTotalPoin = mysqli_query($conn, "
    SELECT SUM(poin) AS total_poin
    FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
    AND status='disetujui'
");

$dataPoin = mysqli_fetch_assoc($queryTotalPoin);
$totalPoin = $dataPoin['total_poin'] ?? 0;

$queryTotalPengajuan = mysqli_query($conn, "
    SELECT COUNT(*) AS total_pengajuan
    FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
");

$dataPengajuan = mysqli_fetch_assoc($queryTotalPengajuan);
$totalPengajuan = $dataPengajuan['total_pengajuan'] ?? 0;

$queryLaporan = mysqli_query($conn, "
    SELECT * FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
    ORDER BY id DESC
");

if (!$queryLaporan) {
    die("Query laporan error : " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mahasiswa</title>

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
    padding:35px;
    color:#0f172a;
}

.container{
    max-width:1150px;
    margin:auto;
}

h1{
    text-align:center;
    color:white;
    margin-bottom:28px;
    font-size:34px;
    text-shadow:0 4px 12px rgba(0,0,0,.35);
}

.card{
    background:rgba(255,255,255,.96);
    padding:28px;
    border-radius:24px;
    margin-bottom:25px;
    box-shadow:0 18px 45px rgba(0,0,0,.22);
    overflow-x:auto;
}

.info{
    background:#eff6ff;
    padding:24px;
    border-radius:18px;
    border-left:6px solid #2563eb;
    line-height:31px;
}

.info h3{
    color:#1e3a8a;
    margin-bottom:12px;
}

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:22px;
    margin:25px 0;
}

.stat-box{
    background:linear-gradient(135deg,#ffffff,#eff6ff);
    padding:28px;
    border-radius:22px;
    text-align:center;
    box-shadow:0 14px 35px rgba(0,0,0,.18);
    border-left:6px solid #2563eb;
    transition:.3s;
}

.stat-box:hover{
    transform:translateY(-7px);
}

.stat-box h2{
    color:#2563eb;
    font-size:44px;
    margin-bottom:8px;
}

.stat-box p{
    color:#475569;
    font-weight:700;
}

table{
    width:100%;
    border-collapse:collapse;
    border-radius:18px;
    overflow:hidden;
}

th{
    background:#2563eb;
    color:white;
    padding:15px;
    text-align:left;
}

td{
    padding:15px;
    border-bottom:1px solid #e5e7eb;
    color:#334155;
}

tr:hover{
    background:#eff6ff;
}

.status{
    padding:7px 12px;
    border-radius:999px;
    color:white;
    font-size:13px;
    font-weight:700;
    display:inline-block;
}

.disetujui{
    background:#16a34a;
}

.ditolak{
    background:#dc2626;
}

.menunggu{
    background:#f59e0b;
}

.btn{
    display:inline-block;
    padding:12px 16px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:12px;
    margin-bottom:18px;
    border:none;
    cursor:pointer;
    font-weight:700;
    transition:.3s;
}

.btn:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

.btn-back{
    background:#64748b;
}

.btn-back:hover{
    background:#475569;
}

@media print{
    .btn{
        display:none;
    }

    body{
        background:white;
        padding:0;
    }

    h1{
        color:#1e3a8a;
        text-shadow:none;
    }

    .card,
    .stat-box{
        box-shadow:none;
    }
}

@media(max-width:768px){
    body{
        padding:18px;
    }

    h1{
        font-size:25px;
    }

    table{
        min-width:780px;
    }
}
    </style>
</head>
<body>

<div class="container">

    <h1>Laporan Kredit Poin Mahasiswa</h1>

    <button onclick="window.print()" class="btn">
        Cetak Laporan
    </button>

    <a href="mahasiswa.php" class="btn btn-back">
        Kembali
    </a>

    <div class="card">
        <div class="info">
            <h3>Data Mahasiswa</h3>
            <p><b>Nama:</b> <?= $dataMahasiswa['nama']; ?></p>
            <p><b>NIM:</b> <?= $dataMahasiswa['nim']; ?></p>
            <p><b>Jurusan:</b> <?= $dataMahasiswa['jurusan']; ?></p>
            <p><b>Angkatan:</b> <?= $dataMahasiswa['angkatan']; ?></p>
        </div>
    </div>

    <div class="stats">
        <div class="stat-box">
            <h2><?= $totalPengajuan; ?></h2>
            <p>Total Pengajuan</p>
        </div>

        <div class="stat-box">
            <h2><?= $totalPoin; ?></h2>
            <p>Total Poin Disetujui</p>
        </div>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Poin</th>
                <th>Status</th>
                <th>Catatan</th>
                <th>Tanggal</th>
            </tr>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($queryLaporan)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['kegiatan']; ?></td>
                <td><?= $row['poin']; ?></td>
                <td>
                    <span class="status <?= $row['status']; ?>">
                        <?= ucfirst($row['status']); ?>
                    </span>
                </td>
                <td><?= $row['catatan'] ?? '-'; ?></td>
                <td><?= $row['tanggal']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>