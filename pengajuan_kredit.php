<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once 'config.php';

if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    echo "<script>
        alert('Silakan login sebagai mahasiswa');
        window.location='index.php';
    </script>";
    exit;
}

$user_id = (int) $_SESSION['id'];
$pesan = '';

function aman($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

$queryMahasiswa = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id=$user_id
    AND role='mahasiswa'
");

if (!$queryMahasiswa) {
    die('Query mahasiswa error: ' . mysqli_error($conn));
}

$mahasiswa = mysqli_fetch_assoc($queryMahasiswa);

if (!$mahasiswa) {
    echo "<script>
        alert('Data mahasiswa tidak ditemukan');
        window.location='index.php';
    </script>";
    exit;
}

/* SIMPAN PENGAJUAN */
if (isset($_POST['simpan'])) {
    $id_kegiatan = (int) ($_POST['id_kegiatan'] ?? 0);
    $keterangan  = aman($conn, $_POST['keterangan'] ?? '');
    $berkas      = '';

    $qKegiatan = mysqli_query($conn, "
        SELECT 
            kegiatan_poin.*
        FROM kegiatan_poin
        INNER JOIN kriteria 
            ON kegiatan_poin.kriteria = kriteria.nama_kriteria
        WHERE kegiatan_poin.id='$id_kegiatan'
    ");

    if (!$qKegiatan) {
        die('Query kegiatan error: ' . mysqli_error($conn));
    }

    $kegiatan = mysqli_fetch_assoc($qKegiatan);

    if (!$kegiatan) {
        $pesan = "<div class='alert error'>Kegiatan tidak valid atau kriterianya sudah dihapus.</div>";
    } else {
        if (!empty($_FILES['berkas']['name'])) {
            $folder = 'uploads/';

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $nama_asli = $_FILES['berkas']['name'];
            $tmp       = $_FILES['berkas']['tmp_name'];
            $ukuran    = $_FILES['berkas']['size'];
            $ext       = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
            $boleh     = ['jpg', 'jpeg', 'png', 'pdf'];

            if (!in_array($ext, $boleh)) {
                $pesan = "<div class='alert error'>Format berkas harus JPG, JPEG, PNG, atau PDF.</div>";
            } elseif ($ukuran > 2 * 1024 * 1024) {
                $pesan = "<div class='alert error'>Ukuran berkas maksimal 2 MB.</div>";
            } else {
                $berkas = 'bukti_' . time() . '_' . rand(100, 999) . '.' . $ext;

                if (!move_uploaded_file($tmp, $folder . $berkas)) {
                    $pesan = "<div class='alert error'>Upload berkas gagal.</div>";
                }
            }
        }

        if ($pesan == '') {
            $nama_kegiatan = aman($conn, $kegiatan['nama_kegiatan']);
            $poin          = (int) $kegiatan['poin'];

            $simpan = mysqli_query($conn, "
                INSERT INTO kredit_poin
                (user_id, kegiatan, poin, keterangan, berkas, status, catatan, tanggal)
                VALUES
                ('$user_id', '$nama_kegiatan', '$poin', '$keterangan', '$berkas', 'menunggu', '', NOW())
            ");

            if ($simpan) {
                echo "<script>
                    alert('Pengajuan kredit poin berhasil dikirim');
                    window.location='pengajuan_kredit.php';
                </script>";
                exit;
            } else {
                $pesan = "<div class='alert error'>Gagal menyimpan pengajuan: " . mysqli_error($conn) . "</div>";
            }
        }
    }
}

/* DATA KEGIATAN DARI ADMIN */
$dataKegiatan = mysqli_query($conn, "
    SELECT 
        kegiatan_poin.id,
        kegiatan_poin.nama_kegiatan,
        kegiatan_poin.kriteria,
        kegiatan_poin.poin
    FROM kegiatan_poin
    INNER JOIN kriteria 
        ON kegiatan_poin.kriteria = kriteria.nama_kriteria
    ORDER BY kegiatan_poin.kriteria ASC, kegiatan_poin.nama_kegiatan ASC
");

if (!$dataKegiatan) {
    die('Query kegiatan error: ' . mysqli_error($conn));
}

/* RIWAYAT */
$riwayat = mysqli_query($conn, "
    SELECT * FROM kredit_poin
    WHERE user_id='$user_id'
    ORDER BY id DESC
");

if (!$riwayat) {
    die('Query riwayat error: ' . mysqli_error($conn));
}

/* TOTAL POIN */
$qTotal = mysqli_query($conn,"
    SELECT COALESCE(SUM(poin),0) AS total_poin
    FROM kredit_poin
    WHERE user_id=$user_id
    AND status='disetujui'
");

$totalData = mysqli_fetch_assoc($qTotal);
$totalPoin = $totalData['total_poin'] ?? 0;

$dataKriteria = mysqli_query($conn, "
    SELECT *
    FROM kriteria
    ORDER BY nama_kriteria ASC
");

$dataKegiatanArray = [];

$qKegiatan = mysqli_query($conn, "
    SELECT *
    FROM kegiatan_poin
    ORDER BY nama_kegiatan ASC
");

while ($row = mysqli_fetch_assoc($qKegiatan)) {
    $dataKegiatanArray[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Kredit Poin</title>

    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}

        body{
            min-height:100vh;
            background:
                linear-gradient(rgba(15,23,42,.78),rgba(30,58,138,.78)),
                url('gambar/bg.jpg');
            background-size:cover;
            background-position:center;
            background-attachment:fixed;
            color:#0f172a;
        }

        .sidebar{
            width:260px;
            min-height:100vh;
            background:rgba(15,23,42,.95);
            position:fixed;
            left:0;
            top:0;
            padding:25px 20px;
            box-shadow:5px 0 25px rgba(0,0,0,.25);
        }

        .logo{display:flex;justify-content:center;margin-bottom:12px}

        .logo img{
            width:95px;
            height:95px;
            object-fit:cover;
            border-radius:50%;
            border:4px solid #60a5fa;
            background:white;
        }

        .sidebar h2{
            color:white;
            text-align:center;
            margin-bottom:30px;
        }

        .sidebar a{
            display:block;
            color:#dbeafe;
            text-decoration:none;
            padding:13px 15px;
            margin-bottom:10px;
            border-radius:12px;
            font-weight:600;
            transition:.3s;
        }

        .sidebar a:hover,
        .sidebar a.active{
            background:#2563eb;
            color:white;
            transform:translateX(6px);
        }

        .main{
            margin-left:260px;
            padding:35px;
        }

        .navbar{
            background:rgba(255,255,255,.96);
            padding:22px 28px;
            border-radius:22px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
            box-shadow:0 14px 35px rgba(0,0,0,.18);
        }

        .navbar h1{
            color:#1e3a8a;
            font-size:30px;
        }

        .navbar p{
            color:#64748b;
            margin-top:5px;
        }

        .navbar strong{
            background:#eff6ff;
            color:#1e40af;
            padding:10px 15px;
            border-radius:12px;
        }

        .summary{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
            gap:20px;
            margin-bottom:25px;
        }

        .summary-card{
            background:linear-gradient(135deg,#ffffff,#eff6ff);
            border-left:6px solid #2563eb;
            padding:24px;
            border-radius:22px;
            box-shadow:0 14px 35px rgba(0,0,0,.18);
        }

        .summary-card h2{
            color:#2563eb;
            font-size:42px;
            margin-bottom:8px;
        }

        .summary-card p{
            color:#475569;
            font-weight:700;
        }

        .grid{
            display:grid;
            grid-template-columns:420px 1fr;
            gap:25px;
            align-items:start;
        }

        .card{
            background:rgba(255,255,255,.96);
            padding:28px;
            border-radius:24px;
            box-shadow:0 18px 45px rgba(0,0,0,.22);
            overflow-x:auto;
        }

        .card h2,
        .card h3{
            color:#1e3a8a;
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            color:#334155;
            font-weight:700;
        }

        input,
        select,
        textarea{
            width:100%;
            padding:13px 14px;
            margin-bottom:16px;
            border:1px solid #cbd5e1;
            border-radius:14px;
            outline:none;
            background:#f8fafc;
            font-size:15px;
        }

        input[readonly]{
            background:#e2e8f0;
            color:#1e3a8a;
            font-weight:800;
            cursor:not-allowed;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:14px;
            background:#2563eb;
            color:white;
            font-weight:800;
            cursor:pointer;
            transition:.3s;
            font-size:15px;
        }

        button:hover{
            background:#1d4ed8;
            transform:translateY(-2px);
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
            padding:14px;
            text-align:left;
            font-size:14px;
        }

        td{
            padding:14px;
            border-bottom:1px solid #e5e7eb;
            vertical-align:top;
            color:#334155;
        }

        tr:hover{background:#eff6ff}

        .badge{
            padding:7px 12px;
            border-radius:999px;
            font-weight:800;
            font-size:13px;
            display:inline-block;
        }

        .menunggu{background:#fef3c7;color:#92400e}
        .disetujui{background:#dcfce7;color:#166534}
        .ditolak{background:#fee2e2;color:#991b1b}

        .berkas{
            color:#2563eb;
            font-weight:800;
            text-decoration:none;
        }

        .alert{
            padding:15px 18px;
            border-radius:14px;
            margin-bottom:20px;
            font-weight:700;
        }

        .error{
            background:#fee2e2;
            color:#991b1b;
        }

        @media(max-width:1000px){
            .sidebar{
                position:relative;
                width:100%;
                min-height:auto;
            }

            .main{
                margin-left:0;
                padding:18px;
            }

            .grid{
                grid-template-columns:1fr;
            }

            .navbar{
                flex-direction:column;
                align-items:flex-start;
                gap:15px;
            }

            table{
                min-width:850px;
            }
        }
    </style>
</head>
<script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const kegiatan = document.getElementById('id_kegiatan');
    const poinView = document.getElementById('poin_view');

    kegiatan.addEventListener('change', function () {

        const option = this.options[this.selectedIndex];
        const poin = option.getAttribute('data-poin');

        if (poin) {
            poinView.value = poin + ' Poin';
        } else {
            poinView.value = '';
        }

    });

});
</script>
</script>
</script>
<body>

<div class="sidebar">
    <div class="logo">
        <img src="gambar/logo.png" alt="Logo">
    </div>

    <h2>Mahasiswa</h2>

    <a href="mahasiswa.php">Dashboard</a>
    <a href="kreditpoin_m.php">Kredit Poin</a>
    <a href="pengajuan_kredit.php" class="active">Pengajuan Kredit Poin</a>
    <a href="laporan_mahasiswa.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="navbar">
        <div>
            <h1>Pengajuan Kredit Poin</h1>
            <p>Ajukan kegiatan dan unggah bukti pendukung</p>
        </div>

        <strong><?= htmlspecialchars($mahasiswa['nama']); ?></strong>
    </div>

    <div class="summary">
        <div class="summary-card">
            <h2><?= (int) $totalPoin; ?></h2>
            <p>Total Poin Disetujui</p>
        </div>

        <div class="summary-card">
            <h2><?= mysqli_num_rows($riwayat); ?></h2>
            <p>Total Pengajuan</p>
        </div>
    </div>

    <?= $pesan; ?>

    <div class="grid">
       <div class="card">
    <h2>Form Pengajuan</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Pilih Kegiatan</label>
        <select name="id_kegiatan" id="id_kegiatan" required>
            <option value="">-- Pilih Kegiatan --</option>

            <?php
            $qKegiatanForm = mysqli_query($conn,"
                SELECT id,nama_kegiatan,kriteria,poin
                FROM kegiatan_poin
                ORDER BY nama_kegiatan ASC
            ");

            while($keg = mysqli_fetch_assoc($qKegiatanForm)):
            ?>
                <option
                    value="<?= $keg['id']; ?>"
                    data-poin="<?= $keg['poin']; ?>">

                    <?= htmlspecialchars($keg['nama_kegiatan']); ?>
                    | <?= htmlspecialchars($keg['kriteria']); ?>
                    | <?= $keg['poin']; ?> Poin

                </option>
            <?php endwhile; ?>
        </select>

        <label>Poin</label>
        <input
            type="text"
            id="poin_view"
            readonly
            placeholder="Poin akan muncul otomatis">

        <label>Keterangan</label>
        <textarea
            name="keterangan"
            rows="5"
            required
            placeholder="Masukkan keterangan kegiatan"></textarea>

        <label>Upload Bukti</label>
        <input
    type="file"
    name="berkas"
    accept=".jpg,.jpeg,.png,.pdf"
    required>

        <button type="submit" name="simpan">
            Kirim Pengajuan
        </button>

    </form>
</div>

        <div class="card">
            <h3>Riwayat Pengajuan</h3>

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

                <?php if (mysqli_num_rows($riwayat) > 0) : ?>
                    <?php $no = 1; while ($r = mysqli_fetch_assoc($riwayat)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= htmlspecialchars($r['kegiatan']); ?></b></td>
                            <td><?= (int) $r['poin']; ?></td>
                            <td><?= nl2br(htmlspecialchars($r['keterangan'])); ?></td>
                            <td>
<?php if (!empty($r['berkas'])) : ?>
    <a class="berkas"
       href="uploads/<?= urlencode($r['berkas']); ?>"
       target="_blank">
       Lihat Berkas
    </a>
<?php else : ?>
    -
<?php endif; ?>
</td>
                            <td>
                                <span class="badge <?= htmlspecialchars($r['status']); ?>">
                                    <?= ucfirst(htmlspecialchars($r['status'])); ?>
                                </span>
                            </td>
                            <td><?= !empty($r['catatan']) ? htmlspecialchars($r['catatan']) : '-'; ?></td>
                            <td><?= htmlspecialchars($r['tanggal']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="8" style="text-align:center;color:#64748b;">
                            Belum ada pengajuan kredit poin.
                        </td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<script>
const selectKegiatan = document.getElementById('id_kegiatan');
const poinView = document.getElementById('poin_view');

selectKegiatan.addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const poin = selectedOption.getAttribute('data-poin');

    poinView.value = poin ? poin + ' poin' : '';
});
</script>

</body>
</html>