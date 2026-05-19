<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = 'Edit Anggota';
include '../layout/header.php';
include '../layout/sidebar.php';

$id = intval($_GET['id']);
$data = mysqli_query($conn, "SELECT * FROM anggota WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    
    mysqli_query($conn, "UPDATE anggota SET nama='$nama', alamat='$alamat' WHERE id='$id'");
    header("Location: anggota.php");
    exit;
}
?>

<div class="main">

    <div class="topbar-modern">
        <h2>Edit Anggota</h2>
    </div>

    <div class="card-box">

        <form method="POST" class="form-modern">
            <input type="text" name="nama" placeholder="Nama" value="<?= $d['nama']; ?>" required>
            <input type="text" name="alamat" placeholder="Alamat" value="<?= $d['alamat']; ?>" required>
            <button class="btn-add" name="simpan">Simpan</button>
            <a href="anggota.php" class="btn-cancel">Batal</a>
        </form>

    </div>

</div>

<?php include '../layout/tooter.php'; ?>