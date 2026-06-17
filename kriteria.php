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
    $id = (int) $_GET['edit'];

    $queryEdit = mysqli_query($conn, "
        SELECT * FROM kriteria
        WHERE id='$id'
    ");

    if ($queryEdit && mysqli_num_rows($queryEdit) > 0) {
        $dataEdit = mysqli_fetch_assoc($queryEdit);
    }
}

/* TAMBAH KRITERIA */
if (isset($_POST['simpan'])) {
    $nama_kriteria = mysqli_real_escape_string($conn, $_POST['nama_kriteria'] ?? '');
    $bobot = (int) ($_POST['bobot'] ?? 0);

    $cek = mysqli_query($conn, "
        SELECT id FROM kriteria
        WHERE nama_kriteria='$nama_kriteria'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Kriteria sudah ada');
            window.location='kriteria.php';
        </script>";
        exit;
    }

    $query = mysqli_query($conn, "
        INSERT INTO kriteria
        (nama_kriteria, bobot)
        VALUES
        ('$nama_kriteria', '$bobot')
    ");

    if ($query) {
        echo "<script>
            alert('Kriteria berhasil ditambahkan');
            window.location='kriteria.php';
        </script>";
        exit;
    }

    die("Query Error : " . mysqli_error($conn));
}

/* UPDATE KRITERIA */
if (isset($_POST['update'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $nama_lama = mysqli_real_escape_string($conn, $_POST['nama_lama'] ?? '');
    $nama_kriteria = mysqli_real_escape_string($conn, $_POST['nama_kriteria'] ?? '');
    $bobot = (int) ($_POST['bobot'] ?? 0);

    $query = mysqli_query($conn, "
        UPDATE kriteria SET
            nama_kriteria='$nama_kriteria',
            bobot='$bobot'
        WHERE id='$id'
    ");

    if ($query) {
        mysqli_query($conn, "
            UPDATE kegiatan_poin SET
                kriteria='$nama_kriteria'
            WHERE kriteria='$nama_lama'
        ");

        echo "<script>
            alert('Kriteria berhasil diubah');
            window.location='kriteria.php';
        </script>";
        exit;
    }

    die("Query Error : " . mysqli_error($conn));
}

/* HAPUS KRITERIA */
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $queryNama = mysqli_query($conn, "
        SELECT nama_kriteria FROM kriteria
        WHERE id='$id'
    ");

    $dataNama = mysqli_fetch_assoc($queryNama);
    $nama_kriteria = $dataNama['nama_kriteria'] ?? '';

    mysqli_query($conn, "
        DELETE FROM kriteria
        WHERE id='$id'
    ");

    mysqli_query($conn, "
        UPDATE kegiatan_poin SET
            kriteria='-'
        WHERE kriteria='$nama_kriteria'
    ");

    echo "<script>
        alert('Kriteria berhasil dihapus');
        window.location='kriteria.php';
    </script>";
    exit;
}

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
    <title>Data Kriteria</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            padding: 35px;
            background:
                linear-gradient(rgba(15,23,42,.78), rgba(30,58,138,.78)),
                url('gambar/bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .container {
            max-width: 1000px;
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

        .card h2 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 15px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,.15);
        }

        button {
            padding: 13px 18px;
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

        tr:hover {
            background: #eff6ff;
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

        .btn-edit:hover {
            background: #15803d;
        }

        .btn-hapus {
            background: #dc2626;
        }

        .btn-hapus:hover {
            background: #b91c1c;
        }

        .btn-back {
            margin-top: 15px;
            background: #64748b;
            padding: 12px 16px;
            border-radius: 10px;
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

    <h1>Data Kriteria</h1>

    <div class="card">
        <h2><?= isset($_GET['edit']) ? 'Edit Kriteria' : 'Tambah Kriteria'; ?></h2>

        <form method="POST" class="form-grid">
            <input type="hidden" name="id" value="<?= htmlspecialchars($dataEdit['id'] ?? ''); ?>">
            <input type="hidden" name="nama_lama" value="<?= htmlspecialchars($dataEdit['nama_kriteria'] ?? ''); ?>">

            <input type="text"
                   name="nama_kriteria"
                   placeholder="Nama Kriteria"
                   value="<?= htmlspecialchars($dataEdit['nama_kriteria'] ?? ''); ?>"
                   required>

            <input type="number"
                   min="0"
                   step="1"
                   name="bobot"
                   placeholder="Bobot"
                   value="<?= (int)($dataEdit['bobot'] ?? 0); ?>"
                   required>

            <?php if (isset($_GET['edit'])) : ?>
                <button type="submit" name="update">Update</button>
            <?php else : ?>
                <button type="submit" name="simpan">Simpan</button>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Kriteria</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Kriteria</th>
                <th>Bobot</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($dataKriteria)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_kriteria'] ?? '-'); ?></td>
                    <td><?= (int)($row['bobot'] ?? 0); ?></td>
                    <td>
                        <a href="kriteria.php?edit=<?= $row['id']; ?>" class="btn-edit">
                            Edit
                        </a>

                        <a href="kriteria.php?hapus=<?= $row['id']; ?>"
                           class="btn-hapus"
                           onclick="return confirm('Yakin ingin menghapus kriteria ini?')">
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