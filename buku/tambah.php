<?php include '../config/koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="mb-4">Tambah Buku</h2>

<form method="POST">
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control">
    </div>

    <div class="mb-3">
        <label>Kategori</label>
        <input type="text" name="id_kategori" class="form-control">
    </div>

    <div class="mb-3">
        <label>Tahun</label>
        <input type="number" name="tahun" class="form-control">
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control">
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="tampil.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO buku 
    (judul, penulis, id_kategori, tahun_terbit, stok)
    VALUES 
    ('$_POST[judul]','$_POST[penulis]','$_POST[id_kategori]','$_POST[tahun]','$_POST[stok]')");

    echo "<script>alert('Data berhasil ditambah');window.location='tampil.php';</script>";
}
?>

</body>
</html>