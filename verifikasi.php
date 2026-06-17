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

/* PROSES VERIFIKASI */
if (isset($_POST['verifikasi'])) {
    $id_pengajuan = $_POST['id_pengajuan'];
    $status       = $_POST['status'];
    $catatan      = mysqli_real_escape_string($conn, $_POST['catatan']);

    $update = mysqli_query($conn, "
        UPDATE kredit_poin SET
        status='$status',
        catatan='$catatan'
        WHERE id='$id_pengajuan'
    ");

    if ($update) {
        echo "<script>
            alert('Pengajuan berhasil diverifikasi');
            window.location='verifikasi.php';
        </script>";
    } else {
        echo "Query Error : " . mysqli_error($conn);
    }
}

/* AMBIL DATA PENGAJUAN */
$dataPengajuan = mysqli_query($conn, "
    SELECT kredit_poin.*, users.nama, users.nim, users.jurusan, users.angkatan
    FROM kredit_poin
    JOIN users ON kredit_poin.user_id = users.id
    ORDER BY kredit_poin.id DESC
");

if (!$dataPengajuan) {
    die("Query Error : " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Kredit Poin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 1300px;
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
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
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

        select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        textarea {
            min-height: 70px;
        }

        button {
            width: 100%;
            padding: 9px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .berkas {
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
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

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 15px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Verifikasi Pengajuan Kredit Poin</h1>

    <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Mahasiswa</th>
                <th>Kegiatan</th>
                <th>Poin</th>
                <th>Keterangan</th>
                <th>Berkas</th>
                <th>Status</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($dataPengajuan)) : ?>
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

                <td>
                    <?= $row['catatan'] ?? '-'; ?>
                </td>

                <td>
                    <form method="POST">
                        <input type="hidden" name="id_pengajuan" value="<?= $row['id']; ?>">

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
                            Simpan
                        </button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <a href="dosen.php" class="btn-back">Kembali</a>
    </div>

</div>

</body>
</html>