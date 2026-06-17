<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    echo "<script>
        alert('Silakan login sebagai admin');
        window.location='index.php';
    </script>";
    exit;
}

/* PROSES VERIFIKASI */
if (isset($_POST['verifikasi'])) {
    $id_pengajuan = $_POST['id_pengajuan'];
    $status = $_POST['status'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    $update = mysqli_query($conn, "
        UPDATE kredit_poin SET
        status='$status',
        catatan='$catatan'
        WHERE id='$id_pengajuan'
    ");

    if ($update) {
        echo "<script>
            alert('Pengajuan berhasil diverifikasi');
            window.location='verifikasi_admin.php?nim=".$_POST['nim']."';
        </script>";
    } else {
        die('Query Error : ' . mysqli_error($conn));
    }
}

/* CEK DETAIL MAHASISWA */
$nimDetail = $_GET['nim'] ?? '';

if ($nimDetail != '') {
    $nimDetail = mysqli_real_escape_string($conn, $nimDetail);

    $dataPengajuan = mysqli_query($conn, "
        SELECT 
            kredit_poin.*,
            users.nama,
            users.nim,
            users.jurusan,
            users.angkatan
        FROM kredit_poin
        JOIN users ON kredit_poin.user_id = users.id
        WHERE users.nim = '$nimDetail'
        ORDER BY kredit_poin.id DESC
    ");
} else {
    $dataPengajuan = mysqli_query($conn, "
        SELECT 
            users.nama,
            users.nim,
            users.jurusan,
            users.angkatan,
            COUNT(kredit_poin.id) AS total_pengajuan
        FROM kredit_poin
        JOIN users ON kredit_poin.user_id = users.id
        GROUP BY users.nim, users.nama, users.jurusan, users.angkatan
        ORDER BY MAX(kredit_poin.id) DESC
    ");
}

if (!$dataPengajuan) {
    die("Query Error : " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Admin</title>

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
            box-shadow:0 18px 45px rgba(0,0,0,.22);
            overflow-x:auto;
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

        select,
        textarea{
            width:100%;
            padding:11px;
            border:1px solid #cbd5e1;
            border-radius:12px;
            margin-bottom:10px;
            outline:none;
            background:#f8fafc;
        }

        textarea{
            min-height:80px;
            resize:vertical;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:12px;
            background:#2563eb;
            color:white;
            cursor:pointer;
            font-weight:700;
        }

        button:hover{
            background:#1d4ed8;
        }

        .berkas{
            display:inline-block;
            padding:8px 12px;
            background:#2563eb;
            color:white;
            font-weight:700;
            text-decoration:none;
            border-radius:10px;
        }

        .berkas:hover{
            background:#1d4ed8;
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

        .btn-back{
            display:inline-block;
            margin-top:22px;
            margin-right:10px;
            padding:12px 18px;
            background:#64748b;
            color:white;
            text-decoration:none;
            border-radius:12px;
            font-weight:700;
        }

        .btn-back:hover{
            background:#475569;
        }

        @media(max-width:900px){
            body{
                padding:18px;
            }

            h1{
                font-size:25px;
            }

            table{
                min-width:1100px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>
        <?= $nimDetail == '' ? 'Verifikasi Pengajuan Kredit Poin Admin' : 'Detail Pengajuan Mahasiswa'; ?>
    </h1>

    <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Mahasiswa</th>

                <?php if ($nimDetail == '') : ?>
                    <th>Total Pengajuan</th>
                    <th>Aksi</th>
                <?php else : ?>
                    <th>Kegiatan</th>
                    <th>Poin</th>
                    <th>Keterangan</th>
                    <th>Berkas</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($dataPengajuan)) : ?>

                <?php if ($nimDetail == '') : ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <b><?= $row['nama']; ?></b><br>
                            NIM: <?= $row['nim']; ?><br>
                            Jurusan: <?= $row['jurusan']; ?><br>
                            Angkatan: <?= $row['angkatan']; ?>
                        </td>

                        <td>
                            <b><?= $row['total_pengajuan']; ?></b> Pengajuan
                        </td>

                        <td>
                            <a href="verifikasi_admin.php?nim=<?= $row['nim']; ?>" class="berkas">
                                Lihat Pengajuan
                            </a>
                        </td>
                    </tr>

                <?php else : ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <b><?= $row['nama']; ?></b><br>
                            NIM: <?= $row['nim']; ?><br>
                            Jurusan: <?= $row['jurusan']; ?><br>
                            Angkatan: <?= $row['angkatan']; ?>
                        </td>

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

                        <td>
                            <form method="POST">
                                <input type="hidden" name="id_pengajuan" value="<?= $row['id']; ?>">
                                <input type="hidden" name="nim" value="<?= $row['nim']; ?>">

                                <select name="status" required>
                                    <option value="menunggu" <?= $row['status'] == 'menunggu' ? 'selected' : ''; ?>>
                                        Menunggu
                                    </option>
                                    <option value="disetujui" <?= $row['status'] == 'disetujui' ? 'selected' : ''; ?>>
                                        Disetujui
                                    </option>
                                    <option value="ditolak" <?= $row['status'] == 'ditolak' ? 'selected' : ''; ?>>
                                        Ditolak
                                    </option>
                                </select>

                                <textarea name="catatan" placeholder="Catatan verifikasi"><?= $row['catatan'] ?? ''; ?></textarea>

                                <button type="submit" name="verifikasi">
                                    Simpan Verifikasi
                                </button>
                            </form>
                        </td>
                    </tr>

                <?php endif; ?>

            <?php endwhile; ?>
        </table>

        <?php if ($nimDetail != '') : ?>
            <a href="verifikasi_admin.php" class="btn-back">Kembali ke Daftar Mahasiswa</a>
        <?php endif; ?>

        <a href="admin.php" class="btn-back">Kembali</a>
    </div>

</div>

</body>
</html>