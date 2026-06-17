<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

/*
|--------------------------------------------------------------------------
| CEK LOGIN MAHASISWA
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['id'])) {

    echo "
    <script>
        alert('Silakan login terlebih dahulu');
        window.location='index.php';
    </script>
    ";

    exit;
}

$id_mahasiswa = $_SESSION['id'];

/*
|--------------------------------------------------------------------------
| AMBIL DATA MAHASISWA
|--------------------------------------------------------------------------
*/

$queryMahasiswa = mysqli_query($conn,
    "SELECT * FROM users 
     WHERE id='$id_mahasiswa'
     AND role='mahasiswa'"
);

$dataMahasiswa = mysqli_fetch_assoc($queryMahasiswa);

if (!$dataMahasiswa) {

    echo "
    <script>
        alert('Data mahasiswa tidak ditemukan');
        window.location='index.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| TOTAL POIN WAJIB
|--------------------------------------------------------------------------
*/

$queryWajib= mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total_Wajib
    FROM kredit_poin kp
    JOIN kegiatan_poin kg 
    ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Wajib'
");

$dataWajib = mysqli_fetch_assoc($queryWajib);

$totalWajib = $dataWajib['total_Wajib'] ?? 0;

/*
|--------------------------------------------------------------------------
| TOTAL POIN AKADEMIK
|--------------------------------------------------------------------------
*/

$queryAkademik = mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total_akademik
    FROM kredit_poin kp
    JOIN kegiatan_poin kg 
    ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Akademik'
");

$dataAkademik = mysqli_fetch_assoc($queryAkademik);

$totalAkademik = $dataAkademik['total_akademik'] ?? 0;

/*
|--------------------------------------------------------------------------
| TOTAL POIN NONAKADEMIK
|--------------------------------------------------------------------------
*/

$queryNonAkademik = mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total_nonakademik
    FROM kredit_poin kp
    JOIN kegiatan_poin kg 
    ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Nonakademik'
");

$dataNonAkademik = mysqli_fetch_assoc($queryNonAkademik);

$totalNonAkademik = $dataNonAkademik['total_nonakademik'] ?? 0;

/*
|--------------------------------------------------------------------------
| TOTAL POIN PENUNJANG
|--------------------------------------------------------------------------
*/

$queryPenunjang = mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total_penunjang
    FROM kredit_poin kp
    JOIN kegiatan_poin kg
    ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Penunjang'
");

$dataPenunjang = mysqli_fetch_assoc($queryPenunjang);

$totalPenunjang = $dataPenunjang['total_penunjang'] ?? 0;

/*
|--------------------------------------------------------------------------
| STANDAR KELULUSAN
|--------------------------------------------------------------------------
*/

$minimalWajib = 150;
$minimalAkademik = 300;
$minimalNonAkademik = 250;
$minimalPenunjang = 100;
$minimalTotal = 800;

/*
|--------------------------------------------------------------------------
| TOTAL AKUMULASI
|--------------------------------------------------------------------------
*/

$totalPoin = $totalWajib + $totalAkademik + $totalNonAkademik + $totalPenunjang;
/*
/*
/*
|--------------------------------------------------------------------------
| STATUS WAJIB
|--------------------------------------------------------------------------
*/

$statusWajib = ($totalWajib >= $minimalWajib)
    ? "LULUS"
    : "TIDAK LULUS";

$warnaWajib = ($statusWajib == "LULUS")
    ? "#16a34a"
    : "#dc2626";

/*

/*
|--------------------------------------------------------------------------
| STATUS AKADEMIK
|--------------------------------------------------------------------------
*/

$statusAkademik = ($totalAkademik >= $minimalAkademik)
    ? "LULUS"
    : "TIDAK LULUS";

$warnaAkademik = ($statusAkademik == "LULUS")
    ? "#16a34a"
    : "#dc2626";

/*
|--------------------------------------------------------------------------
| STATUS NONAKADEMIK
|--------------------------------------------------------------------------
*/

$statusNonAkademik = ($totalNonAkademik >= $minimalNonAkademik)
    ? "LULUS"
    : "TIDAK LULUS";

$warnaNonAkademik = ($statusNonAkademik == "LULUS")
    ? "#16a34a"
    : "#dc2626";

/*

/*
|--------------------------------------------------------------------------
| STATUS PENUNJANG
|--------------------------------------------------------------------------
*/

$statusPenunjang = ($totalPenunjang >= $minimalPenunjang)
    ? "LULUS"
    : "TIDAK LULUS";

$warnaPenunjang= ($statusPenunjang == "LULUS")
    ? "#16a34a"
    : "#dc2626";

/*
|--------------------------------------------------------------------------
| STATUS TOTAL BERDASARKAN POIN
|--------------------------------------------------------------------------
*/

$statusTotal = ($totalPoin >= $minimalTotal)
    ? 'LULUS'
    : 'TIDAK LULUS';

$warnaTotal = ($statusTotal == 'LULUS')
    ? '#16a34a'
    : '#dc2626';

    /*
    --------------------------------------------------------------------------
| STATUS TOTAL BERDASARKAN STATUS KATEGORI
|--------------------------------------------------------------------------
*/

$statusTotal = (
    $statusWajib == "LULUS" &&
    $statusAkademik == "LULUS" &&
    $statusNonAkademik == "LULUS" &&
    $statusPenunjang == "LULUS"
) ? "LULUS" : "TIDAK LULUS";

$warnaTotal = ($statusTotal == "LULUS")
    ? "#16a34a"
    : "#dc2626";

/*
|--------------------------------------------------------------------------
| RIWAYAT KREDIT POIN
|--------------------------------------------------------------------------
*/

$riwayat = mysqli_query($conn,
    "SELECT * FROM kredit_poin
     WHERE user_id='$id_mahasiswa'
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kredit Poin Mahasiswa</title>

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
            max-width:1250px;
            margin:auto;
        }

        h1{
            text-align:center;
            color:white;
            margin-bottom:28px;
            font-size:34px;
        }

        .card{
            background:rgba(255,255,255,.96);
            padding:28px;
            border-radius:24px;
            margin-bottom:25px;
            box-shadow:0 18px 45px rgba(0,0,0,.22);
            overflow-x:auto;
        }

        .profile{
            display:grid;
            grid-template-columns:1fr 1.5fr;
            gap:22px;
        }

        .box{
            background:#eff6ff;
            padding:24px;
            border-radius:18px;
            border-left:6px solid #2563eb;
        }

        .box h3,
        .card h3{
            color:#1e3a8a;
            margin-bottom:18px;
        }

        .box p{
            color:#334155;
            font-size:16px;
            margin-bottom:10px;
        }

        .total-poin{
            background:linear-gradient(135deg,#dcfce7,#bbf7d0);
            border-radius:18px;
            padding:25px;
        }

        .total-poin h3{
            text-align:center;
            color:#166534;
            margin-bottom:22px;
        }

        .total-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:18px;
        }

        .poin-card{
            background:white;
            padding:22px;
            border-radius:18px;
            text-align:center;
            box-shadow:0 6px 18px rgba(0,0,0,.08);
        }

        .poin-card p{
            color:#475569;
            font-weight:bold;
            margin-bottom:10px;
        }

        .poin-card h2{
            font-size:42px;
            color:#166534;
            margin-bottom:12px;
        }

        .status-mini{
            display:inline-block;
            padding:7px 12px;
            border-radius:12px;
            color:white;
            font-size:12px;
            font-weight:bold;
        }

        table{
            width:100%;
            border-collapse:collapse;
            border-radius:18px;
            overflow:hidden;
            margin-top:15px;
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

        .berkas{
            display:inline-block;
            padding:8px 12px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:10px;
            font-weight:700;
        }

        .berkas:hover{
            background:#1d4ed8;
        }

        button{
            padding:12px 18px;
            background:#64748b;
            color:white;
            border:none;
            border-radius:12px;
            cursor:pointer;
            font-weight:bold;
            margin-bottom:20px;
        }

        button:hover{
            background:#475569;
        }

        @media(max-width:768px){

            body{
                padding:18px;
            }

            .profile{
                grid-template-columns:1fr;
            }

            .total-grid{
                grid-template-columns:1fr;
            }

            table{
                min-width:750px;
            }
        }

    </style>

</head>
<body>

<button onclick="history.back()">
    Kembali
</button>

<div class="container">

    <h1>Kredit Poin Mahasiswa</h1>

    <div class="card">

        <div class="profile">

            <!-- DATA MAHASISWA -->
            <div class="box">

                <h3>Data Diri Mahasiswa</h3>

                <p><b>Nama :</b> <?= $dataMahasiswa['nama']; ?></p>

                <p><b>NIM :</b> <?= $dataMahasiswa['nim']; ?></p>

                <p><b>Jurusan :</b> <?= $dataMahasiswa['jurusan']; ?></p>

                <p><b>Angkatan :</b> <?= $dataMahasiswa['angkatan']; ?></p>

                <p><b>Username :</b> <?= $dataMahasiswa['username']; ?></p>

<p>
    <b>Status Kelulusan :</b>
    <span style="color:<?= $warnaTotal; ?>;font-weight:bold">
        <?= $statusTotal; ?>
    </span>
</p>

            </div>

            <!-- TOTAL POIN -->
            <div class="total-poin">

                <h3>Total Kredit Poin Mahasiswa</h3>

                <div class="total-grid">

                 <!-- WAJIB -->
                    <div class="poin-card">

                        <p>Poin Wajib</p>

                        <h2>
                            <?= $totalWajib; ?>
                        </h2>

                        <span class="status-mini"
                              style="background:<?= $warnaWajib; ?>;">

                            <?= $statusWajib; ?>

                        </span>

                    </div>

                    <!-- AKADEMIK -->
                    <div class="poin-card">

                        <p>Poin Akademik</p>

                        <h2>
                            <?= $totalAkademik; ?>
                        </h2>

                        <span class="status-mini"
                              style="background:<?= $warnaAkademik; ?>;">

                            <?= $statusAkademik; ?>

                        </span>

                    </div>

                    <!-- NON AKADEMIK -->
                    <div class="poin-card">

                        <p>Poin Nonakademik</p>

                        <h2>
                            <?= $totalNonAkademik; ?>
                        </h2>

                        <span class="status-mini"
                              style="background:<?= $warnaNonAkademik; ?>;">

                            <?= $statusNonAkademik; ?>

                        </span>

                    </div>

                     <!-- PENUNJANG -->
                    <div class="poin-card">

                        <p>Poin Penunjang</p>

                        <h2>
                            <?= $totalPenunjang; ?>
                        </h2>

                        <span class="status-mini"
                              style="background:<?= $warnaPenunjang; ?>;">

                            <?= $statusPenunjang; ?>

                        </span>

                    </div>

                    <!-- AKUMULASI -->
<div class="poin-card">

    <p>Total Akumulasi</p>
    <h2>
        <h2><?= $totalPoin; ?></h2>
</h2>

    <span class="status-mini"
          style="background:<?= $warnaTotal; ?>;">

        <?= $statusTotal; ?>

    </span>

</div>

                </div>

            </div>

        </div>

    </div>

    <!-- RIWAYAT -->
    <div class="card">

        <h3>Riwayat Kredit Poin</h3>

        <table>

            <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Poin</th>
                <th>Keterangan</th>
                <th>Berkas</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;

            while($row = mysqli_fetch_assoc($riwayat)) :
            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td>
                    <?= $row['kegiatan']; ?>
                </td>

                <td>
                    <?= $row['poin']; ?>
                </td>

                <td>
                    <?= $row['keterangan']; ?>
                </td>

                <td>

                    <?php if($row['berkas'] != "") : ?>

                        <a href="uploads/<?= $row['berkas']; ?>"
                           target="_blank"
                           class="berkas">

                           Lihat Berkas

                        </a>

                    <?php else : ?>

                        Tidak ada berkas

                    <?php endif; ?>

                </td>

                <td>
                    <?= $row['status']; ?>
                </td>

            </tr>

            <?php endwhile; ?>

        </table>

    </div>

</div>

</body>
</html>