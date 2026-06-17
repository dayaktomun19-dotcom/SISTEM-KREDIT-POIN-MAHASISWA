<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'dosen') {
    echo "<script>
        alert('Silakan login sebagai dosen');
        window.location='index.php';
    </script>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "<script>
        alert('ID mahasiswa tidak ditemukan');
        window.location='data_mahasiswa_dosen.php';
    </script>";
    exit;
}

$id_mahasiswa = $_GET['id'];

$queryMahasiswa = mysqli_query($conn, "
    SELECT * FROM users
    WHERE id='$id_mahasiswa'
    AND role='mahasiswa'
");

if (!$queryMahasiswa) {
    die("Query mahasiswa error : " . mysqli_error($conn));
}

$mahasiswa = mysqli_fetch_assoc($queryMahasiswa);

if (!$mahasiswa) {
    echo "<script>
        alert('Data mahasiswa tidak ditemukan');
        window.location='data_mahasiswa_dosen.php';
    </script>";
    exit;
}

$queryPoin = mysqli_query($conn, "
    SELECT SUM(poin) AS total_poin
    FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
    AND status='disetujui'
");

$dataPoin = mysqli_fetch_assoc($queryPoin);
$totalPoin = $dataPoin['total_poin'] ?? 0;

$queryRiwayat = mysqli_query($conn, "
    SELECT * FROM kredit_poin
    WHERE user_id='$id_mahasiswa'
    ORDER BY id DESC
");

if (!$queryRiwayat) {
    die("Query riwayat error : " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,.1);
        }

        .profile {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .box {
            background: #eff6ff;
            padding: 20px;
            border-radius: 12px;
        }

        .box h3 {
            color: #2563eb;
            margin-bottom: 15px;
        }

        .total-box {
            background: #dcfce7;
            color: #166534;
            text-align: center;
            padding: 25px;
            border-radius: 12px;
        }

        .total-box h2 {
            font-size: 42px;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
            display: inline-block;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .disetujui {
            background: #dcfce7;
            color: #166534;
        }

        .ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .berkas {
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .berkas:hover {
            text-decoration: underline;
        }

        .btn-back {
            display: inline-block;
            padding: 12px 15px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .btn-back:hover {
            background: #475569;
        }

        @media(max-width: 768px) {
            .profile {
                grid-template-columns: 1fr;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Detail Data Mahasiswa</h1>

    <div class="card">
        <div class="profile">

            <div class="box">
                <h3>Data Diri Mahasiswa</h3>

                <p><b>Nama:</b> <?= $mahasiswa['nama']; ?></p><br>
                <p><b>NIM:</b> <?= $mahasiswa['nim']; ?></p><br>
                <p><b>Jurusan:</b> <?= $mahasiswa['jurusan']; ?></p><br>
                <p><b>Angkatan:</b> <?= $mahasiswa['angkatan']; ?></p><br>
                <p><b>Username:</b> <?= $mahasiswa['username']; ?></p>
            </div>

            <div class="total-box">
                <h3>Total Poin Disetujui</h3>
                <h2><?= $totalPoin; ?></h2>
                <p>Poin</p>
            </div>

        </div>
    </div>

    <div class="card">
        <h3>Riwayat Pengajuan Kredit Poin</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Poin</th>
                <th>Keterangan</th>
                <th>Berkas</th>
                <th>Status</th>
                <th>Catatan</th>
                <th>Tanggal</th>
            </tr>

            <?php if (mysqli_num_rows($queryRiwayat) > 0) : ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($queryRiwayat)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['kegiatan']; ?></td>
                        <td><?= $row['poin']; ?></td>
                        <td><?= $row['keterangan']; ?></td>
                        <td>
                            <?php if (!empty($row['berkas'])) : ?>
                                <a href="uploads/<?= $row['berkas']; ?>" target="_blank" class="berkas">
                                    Lihat Berkas
                                </a>
                            <?php else : ?>
                                Tidak ada berkas
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $row['status']; ?>">
                                <?= ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?= $row['catatan'] ?? '-'; ?></td>
                        <td><?= $row['tanggal']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr>
                    <td colspan="8" style="text-align:center; color:#777;">
                        Belum ada pengajuan kredit poin.
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>

    <a href="data_mahasiswa.php" class="btn-back">
        Kembali
    </a>

</div>

</body>
</html>