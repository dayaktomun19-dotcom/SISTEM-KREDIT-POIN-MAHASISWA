<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    echo "<script>
        alert('Silakan login sebagai admin');
        window.location='index.php';
    </script>";
    exit;
}

/* DATA LAPORAN PER MAHASISWA */
$dataLaporan = mysqli_query($conn, "
    SELECT 
        users.id AS mahasiswa_id,
        users.nama,
        users.nim,
        users.jurusan,
        users.angkatan,
        COUNT(kredit_poin.id) AS total_pengajuan,
        SUM(CASE WHEN kredit_poin.status='disetujui' THEN kredit_poin.poin ELSE 0 END) AS total_poin,
        SUM(CASE WHEN kredit_poin.status='menunggu' THEN 1 ELSE 0 END) AS total_menunggu,
        SUM(CASE WHEN kredit_poin.status='disetujui' THEN 1 ELSE 0 END) AS total_disetujui,
        SUM(CASE WHEN kredit_poin.status='ditolak' THEN 1 ELSE 0 END) AS total_ditolak
    FROM users
    LEFT JOIN kredit_poin ON kredit_poin.user_id = users.id
    WHERE users.role='mahasiswa'
    GROUP BY users.id
    ORDER BY users.nama ASC
");

if (!$dataLaporan) {
    die('Query Error : ' . mysqli_error($conn));
}

/* TOTAL STATISTIK */
$totalMahasiswa = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='mahasiswa'"));
$totalPengajuan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM kredit_poin"));
$totalDisetujui = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM kredit_poin WHERE status='disetujui'"));
$totalDitolak = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM kredit_poin WHERE status='ditolak'"));
$totalMenunggu = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM kredit_poin WHERE status='menunggu'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kredit Poin</title>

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
            max-width:1350px;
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

        .stats{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(190px,1fr));
            gap:18px;
            margin-bottom:28px;
        }

        .stat-box{
            background:linear-gradient(135deg,#ffffff,#eff6ff);
            padding:24px;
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
            font-size:38px;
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
            font-size:15px;
        }

        td{
            padding:15px;
            border-bottom:1px solid #e5e7eb;
            vertical-align:top;
            color:#334155;
        }

        tr:hover{
            background:#eff6ff;
        }

        td b{
            color:#1e3a8a;
        }

        .badge{
            padding:7px 12px;
            border-radius:999px;
            font-weight:700;
            font-size:13px;
            display:inline-block;
        }

        .menunggu{
            background:#fef3c7;
            color:#92400e;
        }

        .disetujui{
            background:#dcfce7;
            color:#166534;
        }

        .ditolak{
            background:#fee2e2;
            color:#991b1b;
        }

        .btn,
        .btn-sertifikat{
            display:inline-block;
            padding:12px 16px;
            color:white;
            border-radius:12px;
            text-decoration:none;
            border:none;
            cursor:pointer;
            font-weight:700;
            transition:.3s;
            margin-bottom:15px;
        }

        .btn{
            background:#2563eb;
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

        .btn-sertifikat{
            background:#16a34a;
            font-size:13px;
            margin-bottom:0;
        }

        .btn-sertifikat:hover{
            background:#15803d;
            transform:translateY(-2px);
        }

        @media print{
            .btn,
            .btn-back,
            .btn-sertifikat{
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

        @media(max-width:900px){
            body{
                padding:18px;
            }

            h1{
                font-size:25px;
            }

            table{
                min-width:1050px;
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

    <a href="admin.php" class="btn btn-back">
        Kembali
    </a>

    <div class="stats">
        <div class="stat-box">
            <h2><?= $totalMahasiswa; ?></h2>
            <p>Mahasiswa</p>
        </div>

        <div class="stat-box">
            <h2><?= $totalPengajuan; ?></h2>
            <p>Total Pengajuan</p>
        </div>

        <div class="stat-box">
            <h2><?= $totalDisetujui; ?></h2>
            <p>Disetujui</p>
        </div>

        <div class="stat-box">
            <h2><?= $totalDitolak; ?></h2>
            <p>Ditolak</p>
        </div>

        <div class="stat-box">
            <h2><?= $totalMenunggu; ?></h2>
            <p>Menunggu</p>
        </div>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Mahasiswa</th>
                <th>Total Pengajuan</th>
                <th>Total Poin Disetujui</th>
                <th>Menunggu</th>
                <th>Disetujui</th>
                <th>Ditolak</th>
                <th>Sertifikat</th>
            </tr>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($dataLaporan)) : ?>
            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <b><?= $row['nama']; ?></b><br>
                    NIM: <?= $row['nim']; ?><br>
                    Jurusan: <?= $row['jurusan']; ?><br>
                    Angkatan: <?= $row['angkatan']; ?>
                </td>

                <td><?= $row['total_pengajuan']; ?></td>

                <td><?= $row['total_poin'] ?? 0; ?> Poin</td>

                <td>
                    <span class="badge menunggu">
                        <?= $row['total_menunggu']; ?>
                    </span>
                </td>

                <td>
                    <span class="badge disetujui">
                        <?= $row['total_disetujui']; ?>
                    </span>
                </td>

                <td>
                    <span class="badge ditolak">
                        <?= $row['total_ditolak']; ?>
                    </span>
                </td>

                <td>
                    <a href="sertifikat.php?id=<?= $row['mahasiswa_id']; ?>" 
                       target="_blank" 
                       class="btn-sertifikat">
                        Cetak Sertifikat
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>