<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

/* TAMBAH MAHASISWA */
if (isset($_POST['simpan'])) {

    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $jurusan  = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // CEK NIM
    $cekNim = mysqli_query($conn, "
        SELECT * FROM users
        WHERE nim='$nim'
    ");

    if (mysqli_num_rows($cekNim) > 0) {

        echo "
        <script>
            alert('NIM sudah digunakan!');
            window.history.back();
        </script>
        ";

        exit;
    }

    // INSERT DATA
    $query = mysqli_query($conn, "
        INSERT INTO users
        (nama, nim, jurusan, angkatan, username, password, role)
        VALUES
        ('$nama','$nim','$jurusan','$angkatan','$username','$password','mahasiswa')
    ");

    if ($query) {

        echo "
        <script>
            alert('Data mahasiswa berhasil ditambahkan');
            window.location='data_mahasiswa.php';
        </script>
        ";

    } else {

        die('Query Error : ' . mysqli_error($conn));
    }
}
if (isset($_POST['tambah'])) {
    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $jurusan  = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "
        INSERT INTO users 
        (nama, nim, jurusan, angkatan, username, password, role)
        VALUES 
        ('$nama', '$nim', '$jurusan', '$angkatan', '$username', '$password', 'mahasiswa')
    ");

    if ($query) {
        echo "<script>alert('Mahasiswa berhasil ditambahkan'); window.location='datam.php';</script>";
    } else {
        echo "<script>alert('Gagal tambah mahasiswa: " . mysqli_error($conn) . "');</script>";
    }
    
}

/* HAPUS MAHASISWA */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM users WHERE id='$id' AND role='mahasiswa'");

    echo "<script>alert('Data mahasiswa berhasil dihapus'); window.location='datam.php';</script>";
}
if (isset($_POST['import'])) {

    $fileName = $_FILES['file_excel']['tmp_name'];
    $fileType = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);

    if ($fileType != "excel") {
        echo "<script>
            alert('File harus CSV. Simpan Excel sebagai CSV dulu.');
            window.location='datam.php';
        </script>";
        exit;
    }

    $file = fopen($fileName, "r");

    fgetcsv($file);

    while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {

        $nama     = mysqli_real_escape_string($conn, $data[0]);
        $nim      = mysqli_real_escape_string($conn, $data[1]);
        $jurusan  = mysqli_real_escape_string($conn, $data[2]);
        $angkatan = mysqli_real_escape_string($conn, $data[3]);

        $username = $nim;
        $password = md5($nim);

        $cekNim = mysqli_query($conn, "SELECT * FROM users WHERE nim='$nim'");

        if (mysqli_num_rows($cekNim) == 0) {
            mysqli_query($conn, "
                INSERT INTO users
                (nama, nim, jurusan, angkatan, username, password, role)
                VALUES
                ('$nama', '$nim', '$jurusan', '$angkatan', '$username', '$password', 'mahasiswa')
            ");
        }
    }

    fclose($file);

    echo "<script>
        alert('Import data berhasil. NIM yang sama tidak dimasukkan.');
        window.location='datam.php';
    </script>";
}
/* AMBIL DATA MAHASISWA */
$dataMahasiswa = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE role='mahasiswa'
    ORDER BY id DESC
");

if (!$dataMahasiswa) {
    die("Query Error : " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>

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
    text-shadow:0 4px 12px rgba(0,0,0,.35);
}

.card{
    background:rgba(255,255,255,.96);
    padding:28px;
    border-radius:24px;
    margin-bottom:25px;
    box-shadow:0 18px 45px rgba(0,0,0,.22);
}

.card h2{
    color:#1e3a8a;
    margin-bottom:20px;
    font-size:24px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:16px;
}

input,
select{
    width:100%;
    padding:13px 14px;
    border:1px solid #cbd5e1;
    border-radius:12px;
    outline:none;
    background:#f8fafc;
    transition:.3s;
}

input:focus,
select:focus{
    border-color:#2563eb;
    background:white;
    box-shadow:0 0 0 4px rgba(37,99,235,.15);
}

button{
    padding:13px 16px;
    border:none;
    border-radius:12px;
    background:#2563eb;
    color:white;
    cursor:pointer;
    font-weight:700;
    transition:.3s;
}

button:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

body > button{
    background:#64748b;
    margin-bottom:20px;
}

body > button:hover{
    background:#475569;
}

table{
    width:100%;
    border-collapse:collapse;
    border-radius:16px;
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
    vertical-align:top;
    color:#334155;
}

tr:hover{
    background:#eff6ff;
}

td b{
    color:#1e3a8a;
    font-size:16px;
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

.btn-edit,
.btn-hapus{
    color:white;
    padding:9px 13px;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    font-weight:700;
    transition:.3s;
}

.btn-edit{
    background:#16a34a;
    margin-bottom:8px;
}

.btn-edit:hover{
    background:#15803d;
    transform:translateY(-2px);
}

.btn-hapus{
    background:#dc2626;
}

.btn-hapus:hover{
    background:#b91c1c;
    transform:translateY(-2px);
}

p{
    color:#475569;
    font-weight:600;
}

@media(max-width:900px){
    body{
        padding:18px;
    }

    .form-grid{
        grid-template-columns:1fr;
    }

    table{
        display:block;
        overflow-x:auto;
        min-width:800px;
    }

    h1{
        font-size:26px;
    }
}
    </style>
</head>
<body>

<div class="container">

    <h1>Data Mahasiswa</h1>
<div class="card">
    <h2>Upload Data Mahasiswa Excel</h2>

    <form method="POST" enctype="multipart/form-data" class="form-grid">

        <input type="file" name="file_excel" accept=".csv" required>

        <button type="submit" name="import">
            Upload Excel / CSV
        </button>

    </form>

    <p style="margin-top:10px;">
        Format CSV: nama, nim, jurusan, angkatan
    </p>
</div>
    <div class="card">
        <h2>Tambah Mahasiswa Baru</h2>

        <form method="POST" class="form-grid">

            <input type="text" name="nama" placeholder="Nama Mahasiswa" required>

            <input type="text" name="nim" placeholder="NIM" required>

            <input type="text" name="jurusan" placeholder="Jurusan" required>

            <select name="angkatan" required>
                <option value="">-- Pilih Angkatan --</option>
                <option value="2020">2020</option>
                <option value="2021">2021</option>
                <option value="2022">2022</option>
                <option value="2023">2023</option>
                <option value="2024">2024</option>
                <option value="2025">2025</option>
            </select>

            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="tambah">
                Tambah Mahasiswa
            </button>

        </form>
    </div>

    <div class="card">
        <h2>Daftar Mahasiswa</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Data Diri Mahasiswa</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; while ($mhs = mysqli_fetch_assoc($dataMahasiswa)) : ?>

            <tr>
                <td><?= $no++; ?></td>

                <td>
                    <b><?= $mhs['nama']; ?></b><br>
                    <?= $data['nim'] ?? '-'; ?>
                   Jurusan: <?= $mhs['jurusan'] ?? '-'; ?><br>
Angkatan: <?= $mhs['angkatan'] ?? '-'; ?>
                </td>

                <td>
                    <?= $mhs['username']; ?>
                </td>

                <td>
                    <a href="edit_mahasiswa.php?id=<?= $mhs['id']; ?>" class="btn-edit">
                        Edit
                    </a>
                    <a href="detail_mahasiswa_admin.php?id=<?= $mhs['id']; ?>" class="btn-edit">
                        lihat
                    </a>
                    <br>

                    <a href="datam.php?hapus=<?= $mhs['id']; ?>" 
                       class="btn-hapus"
                       onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>
        <a href="admin.php" class="btn-back">
            Kembali
        </a>
    </div>

</div>

</body>
</html>