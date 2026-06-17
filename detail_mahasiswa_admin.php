<?php
session_start();

$conn = mysqli_connect("localhost","root","","multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {

    echo "
    <script>
        alert('ID mahasiswa tidak ditemukan');
        window.location='datam.php';
    </script>
    ";

    exit;
}

$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| DATA MAHASISWA
|--------------------------------------------------------------------------
*/

$queryMahasiswa = mysqli_query($conn,"
    SELECT * FROM users
    WHERE id='$id'
    AND role='mahasiswa'
");

$data = mysqli_fetch_assoc($queryMahasiswa);

if (!$data) {

    echo "
    <script>
        alert('Data mahasiswa tidak ditemukan');
        window.location='datam.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| TOTAL POIN
|--------------------------------------------------------------------------
*/

$queryPoin = mysqli_query($conn,"
    SELECT SUM(poin) AS total_poin
    FROM kredit_poin
    WHERE user_id='$id'
    AND status='disetujui'
");

$dataPoin = mysqli_fetch_assoc($queryPoin);

$totalPoin = $dataPoin['total_poin'] ?? 0;
/*
|--------------------------------------------------------------------------
| STATUS KELULUSAN
|--------------------------------------------------------------------------
*/

$minimalPoin = 50;

if ($totalPoin >= $minimalPoin) {

    $statusKelulusan = "LULUS";
    $warnaKelulusan = "#16a34a";

} else {

    $statusKelulusan = "TIDAK LULUS";
    $warnaKelulusan = "#dc2626";
}

/*
|--------------------------------------------------------------------------
| RIWAYAT PENGAJUAN
|--------------------------------------------------------------------------
*/

$queryRiwayat = mysqli_query($conn,"
    SELECT * FROM kredit_poin
    WHERE user_id='$id'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mahasiswa</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            background:
            linear-gradient(rgba(15,23,42,.8), rgba(30,58,138,.8)),
            url('gambar/bg.jpg');

            background-size:cover;
            background-position:center;
            background-attachment:fixed;

            padding:30px;
        }

        .container{
            max-width:1200px;
            margin:auto;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:20px;
            margin-bottom:25px;
            box-shadow:0 15px 40px rgba(0,0,0,.2);
        }

        h1{
            text-align:center;
            color:white;
            margin-bottom:25px;
        }

        h2{
            color:#1e3a8a;
            margin-bottom:20px;
        }

        .profile{
            line-height:35px;
        }

        .profile b{
            color:#1e3a8a;
        }

        .poin-box{
            background:#dcfce7;
            padding:25px;
            border-radius:20px;
            text-align:center;
        }

        .poin-box h2{
            color:#166534;
            font-size:55px;
        }

        .poin-box p{
            color:#166534;
            font-size:18px;
            font-weight:bold;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#2563eb;
            color:white;
            padding:14px;
        }

        td{
            padding:14px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f8fafc;
        }

        .status{
            padding:6px 12px;
            border-radius:20px;
            color:white;
            font-size:13px;
            font-weight:bold;
        }

        .menunggu{
            background:#f59e0b;
        }

        .disetujui{
            background:#16a34a;
        }

        .ditolak{
            background:#dc2626;
        }

        .berkas{
            background:#2563eb;
            color:white;
            padding:8px 12px;
            border-radius:8px;
            text-decoration:none;
            font-size:13px;
        }

        .btn-back{
            display:inline-block;
            margin-top:20px;
            background:#64748b;
            color:white;
            padding:12px 18px;
            border-radius:10px;
            text-decoration:none;
        }

        .btn-back:hover{
            background:#475569;
        }
        .kelulusan{
    margin-top:18px;
    padding:12px;
    border-radius:12px;
    color:white;
    font-size:22px;
    font-weight:bold;
    letter-spacing:1px;
}

    </style>

</head>
<body>

<div class="container">

    <h1>Detail Data Mahasiswa</h1>

    <!-- DATA MAHASISWA -->
    <div class="card">

        <h2>Profil Mahasiswa</h2>

        <div class="profile">

            <p><b>Nama :</b> <?= $data['nama']; ?></p>

            <p><b>NIM :</b> <?= $data['nim']; ?></p>

            <p><b>Jurusan :</b> <?= $data['jurusan']; ?></p>

            <p><b>Angkatan :</b> <?= $data['angkatan']; ?></p>

            <p><b>Username :</b> <?= $data['username']; ?></p>

        </div>

    </div>

    <!-- TOTAL POIN -->
    <div class="card">

        <div class="poin-box">

            <h2><?= $totalPoin; ?></h2>

           <p>Total Poin Disetujui</p>

<div class="kelulusan"
     style="background:<?= $warnaKelulusan; ?>;">

    <?= $statusKelulusan; ?>

</div>
        </div>

    </div>

    <!-- RIWAYAT -->
    <div class="card">

        <h2>Riwayat Kredit Poin</h2>

        <table>

            <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Poin</th>
                <th>Keterangan</th>
                <th>Berkas</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>

            <?php if(mysqli_num_rows($queryRiwayat) > 0) : ?>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($queryRiwayat)) :
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['kegiatan']; ?></td>

                    <td><?= $row['poin']; ?></td>

                    <td><?= $row['keterangan']; ?></td>

                    <td>

                        <?php if(!empty($row['berkas'])) : ?>

                            <a href="uploads/<?= $row['berkas']; ?>"
                               target="_blank"
                               class="berkas">

                                Lihat

                            </a>

                        <?php else : ?>

                            Tidak ada

                        <?php endif; ?>

                    </td>

                    <td>

                        <span class="status <?= $row['status']; ?>">

                            <?= ucfirst($row['status']); ?>

                        </span>

                    </td>

                    <td><?= $row['tanggal']; ?></td>

                </tr>

                <?php endwhile; ?>

            <?php else : ?>

                <tr>

                    <td colspan="7" align="center">

                        Belum ada pengajuan kredit poin

                    </td>

                </tr>

            <?php endif; ?>

        </table>

        <a href="datam.php" class="btn-back">
            Kembali
        </a>

    </div>

</div>

</body>
</html>