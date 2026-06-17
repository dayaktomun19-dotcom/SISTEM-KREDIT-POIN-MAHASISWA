<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

/*
|--------------------------------------------------------------------------
| CEK ID
|--------------------------------------------------------------------------
*/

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
| AMBIL DATA MAHASISWA
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn,
    "SELECT * FROM users 
     WHERE id='$id' 
     AND role='mahasiswa'"
);

if (!$query) {
    die("Query Error : " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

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
| UPDATE DATA
|--------------------------------------------------------------------------
*/

if (isset($_POST['update'])) {

    $nama      = $_POST['nama'];
    $nim       = $_POST['nim'];
    $jurusan   = $_POST['jurusan'];
    $angkatan  = $_POST['angkatan'];
    $username  = $_POST['username'];

    if ($_POST['password'] != "") {

        $password = md5($_POST['password']);

        $update = mysqli_query($conn,
            "UPDATE users SET
            nama='$nama',
            nim='$nim',
            jurusan='$jurusan',
            angkatan='$angkatan',
            username='$username',
            password='$password'
            WHERE id='$id'"
        );

    } else {

        $update = mysqli_query($conn,
            "UPDATE users SET
            nama='$nama',
            nim='$nim',
            jurusan='$jurusan',
            angkatan='$angkatan',
            username='$username'
            WHERE id='$id'"
        );
    }

    if ($update) {

        echo "
        <script>
            alert('Data mahasiswa berhasil diupdate');
            window.location='datam.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Data mahasiswa gagal diupdate');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>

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
    max-width:760px;
    margin:auto;
}

.card{
    background:rgba(255,255,255,.96);
    padding:32px;
    border-radius:26px;
    box-shadow:0 20px 50px rgba(0,0,0,.24);
}

.card h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:28px;
    font-size:30px;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:700;
    color:#334155;
}

.input-group input,
.input-group select{
    width:100%;
    padding:14px 15px;
    border:1px solid #cbd5e1;
    border-radius:14px;
    outline:none;
    background:#f8fafc;
    transition:.3s;
    font-size:15px;
}

.input-group input:focus,
.input-group select:focus{
    border-color:#2563eb;
    background:white;
    box-shadow:0 0 0 4px rgba(37,99,235,.15);
}

.btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;
    background:#2563eb;
    color:white;
    font-size:16px;
    font-weight:800;
    cursor:pointer;
    transition:.3s;
}

.btn:hover{
    background:#1d4ed8;
    transform:translateY(-3px);
}

.note{
    font-size:13px;
    color:#64748b;
    margin-top:7px;
}

body > button{
    padding:12px 18px;
    background:#64748b;
    color:white;
    border:none;
    border-radius:13px;
    cursor:pointer;
    font-weight:800;
    margin-bottom:22px;
    transition:.3s;
}

body > button:hover{
    background:#475569;
    transform:translateY(-2px);
}

@media(max-width:768px){
    body{
        padding:18px;
    }

    .card{
        padding:24px;
    }

    .card h2{
        font-size:24px;
    }
}

    </style>

</head>
<body>
<button onclick="history.back()">
    Kembali
</button>
<div class="container">

    <div class="card">

        <h2>Edit Data Mahasiswa</h2>

        <form method="POST">

            <div class="input-group">
                <label>Nama Mahasiswa</label>

                <input type="text"
                       name="nama"
                       value="<?= $data['nama']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>NIM</label>

                <input type="text"
                       name="nim"
                       value="<?= $data['nim']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Jurusan</label>

                <input type="text"
                       name="jurusan"
                       value="<?= $data['jurusan']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Angkatan</label>

                <select name="angkatan" required>

                    <option value="<?= $data['angkatan']; ?>">
                        <?= $data['angkatan']; ?>
                    </option>
                    <option value="2020">2020</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>

                </select>
            </div>

            <div class="input-group">
                <label>Username</label>

                <input type="text"
                       name="username"
                       value="<?= $data['username']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Password Baru</label>

                <input type="password"
                       name="password">

                <div class="note">
                    Kosongkan jika password tidak ingin diganti
                </div>
            </div>

            <button type="submit"
                    name="update"
                    class="btn">

                Update Data Mahasiswa

            </button>

        </form>

    </div>

</div>

</body>
</html>