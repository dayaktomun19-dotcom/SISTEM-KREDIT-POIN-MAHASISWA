<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "multiuser");
$qPengaturan = mysqli_query($conn,"
    SELECT * FROM pengaturan
    LIMIT 1
");

$ttd = mysqli_fetch_assoc($qPengaturan);
if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    die("ID mahasiswa tidak ditemukan");
}

$id = $_GET['id'];
$id_mahasiswa = $id;

/* DATA MAHASISWA */
$query = mysqli_query($conn, "
    SELECT * FROM users
    WHERE id='$id'
    AND role='mahasiswa'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data mahasiswa tidak ditemukan");
}
/* TOTAL POIN WAJIB */
$qWajib = mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total
    FROM kredit_poin kp
    JOIN kegiatan_poin kg ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Wajib'
");

$dWajib = mysqli_fetch_assoc($qWajib);
$totalWajib = $dWajib['total'] ?? 0;

/* TOTAL POIN AKADEMIK */
$qAkademik = mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total
    FROM kredit_poin kp
    JOIN kegiatan_poin kg ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Akademik'
");

$dAkademik = mysqli_fetch_assoc($qAkademik);
$totalAkademik = $dAkademik['total'] ?? 0;

/* TOTAL POIN NONAKADEMIK */
$qNonAkademik = mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total
    FROM kredit_poin kp
    JOIN kegiatan_poin kg ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Nonakademik'
");

$dNonAkademik = mysqli_fetch_assoc($qNonAkademik);
$totalNonAkademik = $dNonAkademik['total'] ?? 0;

/* TOTAL POIN PENUNJANG */
$qPenunjang = mysqli_query($conn, "
    SELECT SUM(kp.poin) AS total
    FROM kredit_poin kp
    JOIN kegiatan_poin kg ON kp.kegiatan = kg.nama_kegiatan
    WHERE kp.user_id='$id_mahasiswa'
    AND kp.status='disetujui'
    AND kg.kriteria='Penunjang'
");

$dPenunjang = mysqli_fetch_assoc($qPenunjang);
$totalPenunjang = $dPenunjang['total'] ?? 0;

/* TOTAL AKUMULASI */
$totalPoin = $totalWajib
           + $totalAkademik
           + $totalNonAkademik
           + $totalPenunjang;


/* STANDAR KELULUSAN */
$statusWajib = ($totalWajib >= 150) ? "LULUS" : "TIDAK LULUS";
$statusAkademik = ($totalAkademik >= 300) ? "LULUS" : "TIDAK LULUS";
$statusNonAkademik = ($totalNonAkademik >= 250) ? "LULUS" : "TIDAK LULUS";
$statusPenunjang = ($totalPenunjang >= 100) ? "LULUS" : "TIDAK LULUS";

/* STATUS AKUMULASI */
if (
    $statusWajib == "LULUS" &&
    $statusAkademik == "LULUS" &&
    $statusNonAkademik == "LULUS" &&
    $statusPenunjang == "LULUS"
) {
    $statusKelulusan = "LULUS";
    $warnaStatus = "#16a34a";
} else {
    $statusKelulusan = "TIDAK LULUS";
    $warnaStatus = "#dc2626";
}

    $statusWajib = ($totalWajib >= 150) ? "LULUS" : "TIDAK LULUS";
$statusAkademik = ($totalAkademik >= 300) ? "LULUS" : "TIDAK LULUS";
$statusNonAkademik = ($totalNonAkademik >= 250) ? "LULUS" : "TIDAK LULUS";
$statusPenunjang = ($totalPenunjang >= 100) ? "LULUS" : "TIDAK LULUS";
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Mahasiswa</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Times New Roman', serif;
        }

        body{
            background:#e2e8f0;
            padding:40px;
        }

        .btn-print{
            display:inline-block;
            margin-bottom:20px;
            padding:12px 20px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:10px;
            font-weight:bold;
        }

        .sertifikat{
            width:1100px;
            min-height:760px;
            margin:auto;
            background:white;
            border:15px solid #2563eb;
            border-radius:25px;
            padding:60px;
            box-shadow:0 15px 40px rgba(0,0,0,.2);
        }

        .border-dalam{
            border:4px solid #93c5fd;
            border-radius:18px;
            padding:35px;
        }

        .logo{
            text-align:center;
            margin-bottom:15px;
        }

        .logo img{
            width:110px;
            height:auto;
        }

        .kampus{
            text-align:center;
            font-size:22px;
            font-weight:bold;
            color:#1e3a8a;
        }

        .judul{
            text-align:center;
            font-size:50px;
            font-weight:bold;
            color:#1e3a8a;
            margin-top:18px;
            letter-spacing:4px;
        }

        .subjudul{
            text-align:center;
            font-size:22px;
            margin-top:8px;
            color:#475569;
        }

        .nama{
            text-align:center;
            font-size:40px;
            font-weight:bold;
            color:#111827;
            margin-top:30px;
            text-transform:uppercase;
        }

        .info{
            text-align:center;
            margin-top:15px;
            font-size:21px;
            color:#334155;
            line-height:36px;
        }

        .status{
            width:320px;
            margin:28px auto;
            text-align:center;
            padding:16px;
            border-radius:18px;
            color:white;
            font-size:30px;
            font-weight:bold;
        }

        .poin-box{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:15px;
            margin-top:25px;
        }

        .poin-item{
            background:#eff6ff;
            border:2px solid #bfdbfe;
            border-radius:15px;
            padding:18px;
            text-align:center;
        }

        .poin-item h3{
            color:#1e3a8a;
            font-size:18px;
            margin-bottom:8px;
        }
        table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    font-size:17px;
}

th{
    background:#1e3a8a;
    color:white;
    padding:12px;
    text-align:center;
}

td{
    padding:12px;
    border:1px solid #d1d5db;
}

td:nth-child(2){
    text-align:left;
    padding-left:20px;
    font-weight:600;
    color:#1e3a8a;
}

        .poin-item p{
            color:#111827;
            font-size:26px;
            font-weight:bold;
        }

        .deskripsi{
            text-align:center;
            margin-top:28px;
            font-size:21px;
            color:#475569;
            line-height:34px;
        }

        .footer{
            margin-top:55px;
            display:flex;
            justify-content:space-between;
            align-items:flex-end;
        }

        .tanggal{
            font-size:19px;
            color:#334155;
        }

        .ttd{
            text-align:center;
        }

        .ttd-space{
            height:80px;
        }

        .ttd h3{
            font-size:22px;
            color:#0f172a;
        }

        .ttd p{
            color:#475569;
        }

        @media print{
            body{
                background:white;
                padding:0;
            }

            .btn-print{
                display:none;
            }

            .sertifikat{
                box-shadow:none;
                margin:0;
                width:100%;
                border:12px solid #2563eb;
            }
        }
    </style>
</head>
<body>

<button onclick="window.print()" class="btn-print">
    Cetak Sertifikat
</button>

<div class="sertifikat">
    <div class="border-dalam">

        <div class="logo">
            <img src="gambar/logo.png" alt="Logo Kampus">
        </div>

        <div class="kampus">
            SISTEM KREDIT POIN MAHASISWA
        </div>

        <div class="judul">
            SERTIFIKAT
        </div>

        <div class="subjudul">
            Diberikan Kepada:
        </div>

        <div class="nama">
            <?= $data['nama']; ?>
        </div>

        <div class="info">
            NIM : <b><?= $data['nim']; ?></b><br>
            Jurusan : <b><?= $data['jurusan']; ?></b><br>
            Angkatan : <b><?= $data['angkatan']; ?></b>
        </div>

        <div class="status" style="background:<?= $warnaStatus; ?>">
            <?= $statusKelulusan; ?>
        </div>

        <h2 style="text-align:center;margin-top:25px;color:#1e3a8a;">
    Rekapitulasi Kredit Poin
</h2>

<table style="width:100%;border-collapse:collapse;margin-top:20px;">
    <tr style="background:#2563eb;color:white;">
        <th style="padding:12px;border:1px solid #ddd;">No</th>
        <th style="padding:12px;border:1px solid #ddd;">Kriteria</th>
        <th style="padding:12px;border:1px solid #ddd;">Poin Total</th>
        <th style="padding:12px;border:1px solid #ddd;">Status</th>
    </tr>

    <tr>
        <td align="center">1</td>
        <td>Wajib</td>
        <td align="center"><?= $totalWajib ?></td>
        <td align="center"><?= $statusWajib ?></td>
    </tr>

    <tr>
        <td align="center">2</td>
        <td>Akademik</td>
        <td align="center"><?= $totalAkademik ?></td>
        <td align="center"><?= $statusAkademik ?></td>
    </tr>

    <tr>
        <td align="center">3</td>
        <td>Nonakademik</td>
        <td align="center"><?= $totalNonAkademik ?></td>
        <td align="center"><?= $statusNonAkademik ?></td>
    </tr>

    <tr>
        <td align="center">4</td>
        <td>Penunjang</td>
        <td align="center"><?= $totalPenunjang ?></td>
        <td align="center"><?= $statusPenunjang ?></td>
    </tr>

    <tr style="background:#f1f5f9;font-weight:bold;">
    <td colspan="2" style="text-align:center; vertical-align:middle;">
        TOTAL AKUMULASI
    </td>

    <td style="text-align:center; vertical-align:middle;">
        <?= $totalPoin ?>
    </td>

    <td style="text-align:center; vertical-align:middle;">
        <?= $statusKelulusan ?>
    </td>
</tr>
</table>

        <div class="deskripsi">
            Sertifikat ini diberikan sebagai bukti bahwa mahasiswa telah memenuhi standar Kredit Poin Mahasiswa.
        </div>

        <div class="footer">
            <div class="tanggal">
    <?= $ttd['kota']; ?>, <?= date('d-m-Y'); ?>
</div>

<div class="ttd">
    <div class="ttd-space"></div>
    <h3><?= $ttd['nama_ttd']; ?></h3>
    <p><?= $ttd['jabatan_ttd']; ?></p>
</div>
        </div>

    </div>
</div>

</body>
</html>