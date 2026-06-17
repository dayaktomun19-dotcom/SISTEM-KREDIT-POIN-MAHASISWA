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
| AMBIL DATA MAHASISWA
|--------------------------------------------------------------------------
*/

$queryMahasiswa = mysqli_query($conn,
    "SELECT * FROM users
     WHERE role='mahasiswa'
     ORDER BY nama ASC"
);

if (!$queryMahasiswa) {
    die("Query mahasiswa error : " . mysqli_error($conn));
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
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f1f5f9;
            padding:30px;
        }

        .container{
            max-width:1200px;
            margin:auto;
        }

        h1{
            text-align:center;
            color:#1e3a8a;
            margin-bottom:25px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        th{
            background:#2563eb;
            color:white;
            padding:14px;
            text-align:left;
        }

        td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f8fafc;
        }

        .badge{
            display:inline-block;
            padding:6px 12px;
            border-radius:20px;
            background:#dcfce7;
            color:#166534;
            font-size:13px;
            font-weight:bold;
        }

        .btn{
            display:inline-block;
            padding:10px 15px;
            border-radius:8px;
            text-decoration:none;
            color:white;
            font-size:14px;
            transition:0.3s;
        }

        .btn-detail{
            background:#2563eb;
        }

        .btn-detail:hover{
            background:#1d4ed8;
        }

        .btn-back{
            margin-top:20px;
            background:#64748b;
        }

        .btn-back:hover{
            background:#475569;
        }

        .search-box{
            margin-bottom:20px;
        }

        .search-box input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
        }

        .search-box input:focus{
            border-color:#2563eb;
        }

        @media(max-width:768px){

            body{
                padding:15px;
            }

            table{
                display:block;
                overflow-x:auto;
            }

            h1{
                font-size:24px;
            }
        }

    </style>

</head>
<body>

<div class="container">

    <h1>Data Mahasiswa</h1>

    <div class="card">

        <!-- SEARCH -->
        <div class="search-box">

            <input type="text"
                   id="searchInput"
                   placeholder="Cari nama atau NIM mahasiswa...">

        </div>

        <!-- TABEL -->
        <table id="tableMahasiswa">

            <tr>
                <th>No</th>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;

            while($mhs = mysqli_fetch_assoc($queryMahasiswa)) :
            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td>
                    <?= $mhs['nama']; ?>
                </td>

                <td>
                    <?= $mhs['nim']; ?>
                </td>

                <td>
                    <?= $mhs['jurusan']; ?>
                </td>

                <td>
                    <?= $mhs['angkatan']; ?>
                </td>

                <td>

                    <span class="badge">
                        Aktif
                    </span>

                </td>

                <td>

                    <a href="detail_mahasiswa.php?id=<?= $mhs['id']; ?>"
                       class="btn btn-detail">

                        Detail

                    </a>

                </td>

            </tr>

            <?php endwhile; ?>

        </table>

        <a href="dosen.php"
           class="btn btn-back">

            Kembali

        </a>

    </div>

</div>

<script>

const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function() {

    let filter = searchInput.value.toLowerCase();

    let table = document.getElementById("tableMahasiswa");

    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {

        let td = tr[i].getElementsByTagName("td");

        let nama = td[1].innerText.toLowerCase();
        let nim  = td[2].innerText.toLowerCase();

        if (nama.includes(filter) || nim.includes(filter)) {

            tr[i].style.display = "";

        } else {

            tr[i].style.display = "none";
        }
    }
});

</script>

</body>
</html>