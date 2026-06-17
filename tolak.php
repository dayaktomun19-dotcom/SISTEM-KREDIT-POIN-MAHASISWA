<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "multiuser");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

/*
|--------------------------------------------------------------------------
| CEK LOGIN DOSEN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'dosen') {

    echo "
    <script>
        alert('Silakan login sebagai dosen');
        window.location='index.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| CEK ID PENGAJUAN
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id'])) {

    echo "
    <script>
        alert('ID pengajuan tidak ditemukan');
        window.location='verifikasi.php';
    </script>
    ";

    exit;
}

$id_pengajuan = $_GET['id'];

/*
|--------------------------------------------------------------------------
| AMBIL DATA PENGAJUAN
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn, "
    SELECT kredit_poin.*, users.nama, users.nim
    FROM kredit_poin
    JOIN users ON kredit_poin.user_id = users.id
    WHERE kredit_poin.id='$id_pengajuan'
");

if (!$query) {
    die("Query Error : " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {

    echo "
    <script>
        alert('Data pengajuan tidak ditemukan');
        window.location='verifikasi.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| PROSES TOLAK
|--------------------------------------------------------------------------
*/

if (isset($_POST['tolak'])) {

    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    $update = mysqli_query($conn, "
        UPDATE kredit_poin SET
        status='ditolak',
        catatan='$catatan'
        WHERE id='$id_pengajuan'
    ");

    if ($update) {

        echo "
        <script>
            alert('Pengajuan berhasil ditolak');
            window.location='verifikasi.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Gagal menolak pengajuan');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tolak Pengajuan Kredit Poin</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f1f5f9;
            padding:30px;
        }

        .container{
            max-width:700px;
            margin:auto;
        }

        h1{
            text-align:center;
            color:#dc2626;
            margin-bottom:25px;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .info{
            background:#fef2f2;
            padding:20px;
            border-radius:12px;
            margin-bottom:20px;
            line-height:30px;
        }

        .info h3{
            color:#dc2626;
            margin-bottom:10px;
        }

        textarea{
            width:100%;
            min-height:120px;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            resize:vertical;
            outline:none;
            margin-top:10px;
            margin-bottom:20px;
        }

        textarea:focus{
            border-color:#dc2626;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#dc2626;
            color:white;
            font-size:16px;
            cursor:pointer;
            font-weight:bold;
        }

        button:hover{
            background:#b91c1c;
        }

        .btn-back{
            display:inline-block;
            width:100%;
            text-align:center;
            margin-top:15px;
            padding:12px;
            background:#64748b;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }

        .btn-back:hover{
            background:#475569;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>Tolak Pengajuan Kredit Poin</h1>

    <div class="card">

        <div class="info">

            <h3>Data Pengajuan</h3>

            <p>
                <b>Nama Mahasiswa :</b>
                <?= $data['nama']; ?>
            </p>

            <p>
                <b>NIM :</b>
                <?= $data['nim']; ?>
            </p>

            <p>
                <b>Kegiatan :</b>
                <?= $data['kegiatan']; ?>
            </p>

            <p>
                <b>Poin :</b>
                <?= $data['poin']; ?>
            </p>

            <p>
                <b>Keterangan :</b>
                <?= $data['keterangan']; ?>
            </p>

        </div>

        <form method="POST">

            <label>
                <b>Catatan Penolakan</b>
            </label>

            <textarea name="catatan"
                      placeholder="Masukkan alasan penolakan..."
                      required></textarea>

            <button type="submit"
                    name="tolak">

                Tolak Pengajuan

            </button>

        </form>

        <a href="verifikasi.php"
           class="btn-back">

            Kembali

        </a>

    </div>

</div>

</body>
</html>