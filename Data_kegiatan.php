<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$dataEdit = [];

/* AMBIL DATA EDIT */
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];

    $queryEdit = mysqli_query($conn, "
        SELECT * FROM kegiatan_poin
        WHERE id='$id_edit'
    ");

    if ($queryEdit && mysqli_num_rows($queryEdit) > 0) {
        $dataEdit = mysqli_fetch_assoc($queryEdit);
    }
}

/* TAMBAH KEGIATAN */
if (isset($_POST['simpan'])) {
    $nama_kegiatan = mysqli_real_escape_string($conn, $_POST['nama_kegiatan'] ?? '');
    $kriteria      = mysqli_real_escape_string($conn, $_POST['kriteria'] ?? '');
    $poin          = mysqli_real_escape_string($conn, $_POST['poin'] ?? '');
    $bukti_dukung  = mysqli_real_escape_string($conn, $_POST['bukti_dukung'] ?? '');

    $query = mysqli_query($conn, "
        INSERT INTO kegiatan_poin
        (nama_kegiatan, kriteria, poin, bukti_dukung)
        VALUES
        ('$nama_kegiatan', '$kriteria', '$poin', '$bukti_dukung')
    ");

    if ($query) {
        echo "<script>
            alert('Kegiatan berhasil ditambahkan');
            window.location='data_kegiatan.php';
        </script>";
        exit;
    }

    die('Query Error : ' . mysqli_error($conn));
}

/* UPDATE KEGIATAN */
if (isset($_POST['update'])) {
    $id            = (int) ($_POST['id'] ?? 0);
    $nama_kegiatan = mysqli_real_escape_string($conn, $_POST['nama_kegiatan'] ?? '');
    $kriteria      = mysqli_real_escape_string($conn, $_POST['kriteria'] ?? '');
    $poin          = mysqli_real_escape_string($conn, $_POST['poin'] ?? '');
    $bukti_dukung  = mysqli_real_escape_string($conn, $_POST['bukti_dukung'] ?? '');

    $update = mysqli_query($conn, "
        UPDATE kegiatan_poin SET
            nama_kegiatan='$nama_kegiatan',
            kriteria='$kriteria',
            poin='$poin',
            bukti_dukung='$bukti_dukung'
        WHERE id='$id'
    ");

    if ($update) {
        echo "<script>
            alert('Kegiatan berhasil diupdate');
            window.location='data_kegiatan.php';
        </script>";
        exit;
    }

    die('Query Update Error : ' . mysqli_error($conn));
}

/* HAPUS KEGIATAN */
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "
        DELETE FROM kegiatan_poin
        WHERE id='$id'
    ");

    echo "<script>
        alert('Kegiatan berhasil dihapus');
        window.location='data_kegiatan.php';
    </script>";
    exit;
}

/* DATA KEGIATAN */
$dataKegiatan = mysqli_query($conn, "
    SELECT * FROM kegiatan_poin
    ORDER BY id DESC
");

/* DATA KRITERIA */
$dataKriteria = mysqli_query($conn, "
    SELECT * FROM kriteria
    ORDER BY nama_kriteria ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kegiatan Poin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                linear-gradient(rgba(15,23,42,.78), rgba(30,58,138,.78)),
                url('gambar/bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 35px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 22px;
            margin-bottom: 25px;
            box-shadow: 0 18px 45px rgba(0,0,0,.22);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 15px;
        }

        input,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,.15);
        }

        button {
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
        }

        .badge {
            padding: 7px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
        }

        .btn-edit,
        .btn-hapus,
        .btn-back {
            display: inline-block;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-edit {
            background: #16a34a;
            margin-right: 5px;
        }

        .btn-hapus {
            background: #dc2626;
        }

        .btn-back {
            margin-top: 15px;
            background: #64748b;
            padding: 12px 16px;
            border-radius: 10px;
        }

        .btn-edit:hover {
            background: #15803d;
        }

        .btn-hapus:hover {
            background: #b91c1c;
        }

        .btn-back:hover {
            background: #475569;
        }

        @media(max-width:768px) {
            .form-grid {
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

    <h1>Data Kegiatan dan Standar Kredit Poin</h1>

    <div class="card">
        <h2><?= isset($_GET['edit']) ? 'Edit Kegiatan' : 'Tambah Kegiatan'; ?></h2>
        <br>

        <form method="POST" class="form-grid">

            <input type="hidden"
                   name="id"
                   value="<?= htmlspecialchars($dataEdit['id'] ?? ''); ?>">

            <input type="text"
                   name="nama_kegiatan"
                   placeholder="Nama kegiatan"
                   value="<?= htmlspecialchars($dataEdit['nama_kegiatan'] ?? ''); ?>"
                   required>

            <select name="kriteria" required>
                <option value="">-- Pilih Kriteria --</option>

                <?php while ($k = mysqli_fetch_assoc($dataKriteria)) : ?>
                    <option value="<?= htmlspecialchars($k['nama_kriteria']); ?>"
                        <?= (($dataEdit['kriteria'] ?? '') == $k['nama_kriteria']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($k['nama_kriteria']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="number"
                   name="poin"
                   placeholder="Poin"
                   value="<?= htmlspecialchars($dataEdit['poin'] ?? ''); ?>"
                   required>

            <input type="text"
                   name="bukti_dukung"
                   placeholder="Bukti Dukung"
                   value="<?= htmlspecialchars($dataEdit['bukti_dukung'] ?? ''); ?>"
                   required>

            <?php if (isset($_GET['edit'])) : ?>
                <button type="submit" name="update">Update Kegiatan</button>
            <?php else : ?>
                <button type="submit" name="simpan">Simpan Kegiatan</button>
            <?php endif; ?>

        </form>
    </div>

    <div class="card">
        <h2>Daftar Standar Kegiatan</h2>
        <br>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Kriteria</th>
                <th>Poin</th>
                <th>Bukti Dukung</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($dataKegiatan)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_kegiatan'] ?? '-'); ?></td>
                    <td>
                        <span class="badge">
                            <?= htmlspecialchars($row['kriteria'] ?? '-'); ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row['poin'] ?? '-'); ?></td>
                    <td><?= htmlspecialchars($row['bukti_dukung'] ?? '-'); ?></td>
                    <td>
                        <a href="data_kegiatan.php?edit=<?= $row['id']; ?>" class="btn-edit">
                            Edit
                        </a>

                        <a href="data_kegiatan.php?hapus=<?= $row['id']; ?>"
                           class="btn-hapus"
                           onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

        <a href="admin.php" class="btn-back">Kembali</a>
    </div>

</div>

</body>
</html>