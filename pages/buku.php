<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
}

# TAMBAH BUKU
if (isset($_POST['tambah'])) {

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $id_kategori = $_POST['id_kategori'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query($conn,"INSERT INTO buku VALUES(
        '',
        '$judul',
        '$penulis',
        '$id_kategori',
        '$tahun',
        '$stok'
    )");

    header("Location: buku.php");
}

# HAPUS
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM buku WHERE id='$id'");

    header("Location: buku.php");
}

# EDIT
if (isset($_POST['edit'])) {

    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $id_kategori = $_POST['id_kategori'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query($conn,"UPDATE buku SET
        judul='$judul',
        penulis='$penulis',
        id_kategori='$id_kategori',
        tahun='$tahun',
        stok='$stok'
        WHERE id='$id'
    ");

    header("Location: buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<?php include '../layout/sidebar.php'; ?>

<div class="main">

    <div class="topbar">
        <h3>Data Buku</h3>
    </div>

    <div class="card-box">

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Buku
        </button>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th width="180">Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php
                $no = 1;

                $data = mysqli_query($conn,"SELECT * FROM buku");

                while($d = mysqli_fetch_array($data)) :
                ?>

                

                <tr>

                    <td><?= $no++; ?></td>
                    <td><?= $d['judul']; ?></td>
                    <td><?= $d['penulis']; ?></td>
                    <td><?= $d['id_kategori']; ?></td>
                    <td><?= $d['tahun']; ?></td>
                    <td><?= $d['stok']; ?></td>

                    <td>

                        <button
                            class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#edit<?= $d['id']; ?>"
                        >
                            Edit
                        </button>

                        <a
                            href="?hapus=<?= $d['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus?')"
                        >
                            Hapus
                        </a>

                    </td>

                </tr>

                <!-- MODAL EDIT -->
                <div class="modal fade" id="edit<?= $d['id']; ?>">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <form method="POST">

                                <div class="modal-header">
                                    <h5>Edit Buku</h5>
                                </div>

                                <div class="modal-body">

                                    <input type="hidden" name="id" value="<?= $d['id']; ?>">


                                    <select name="id_kategori" required>

                                       <option value="">Pilih Kategori</option>

                                    <?php
                                        $kategori = mysqli_query($conn,"
                                          SELECT * FROM kategori
                                       ");

                                       while($k = mysqli_fetch_array($kategori)) :
                                            ?>

                                        <option value="<?= $k['id']; ?>">
                                         <?= $k['nama_kategori']; ?>
                                          </option>

                                     <?php endwhile; ?>

                                        </select>

                                    <input
                                        type="text"
                                        name="judul"
                                        class="form-control mb-2"
                                        value="<?= $d['judul']; ?>"
                                    >

                                    <input
                                        type="text"
                                        name="penulis"
                                        class="form-control mb-2"
                                        value="<?= $d['penulis']; ?>"
                                    >

                                    <input
                                        type="number"
                                        name="tahun"
                                        class="form-control mb-2"
                                        value="<?= $d['tahun']; ?>"
                                    >

                                    <input
                                        type="number"
                                        name="stok"
                                        class="form-control"
                                        value="<?= $d['stok']; ?>"
                                    >

                                </div>

                                <div class="modal-footer">

                                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <button name="edit" class="btn btn-primary">
                                        Simpan
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">
                    <h5>Tambah Buku</h5>
                </div>

                <div class="modal-body">

                    <input
                        type="text"
                        name="judul"
                        class="form-control mb-2"
                        placeholder="Judul Buku"
                        required
                    >

                    <input
                        type="text"
                        name="penulis"
                        class="form-control mb-2"
                        placeholder="Penulis"
                        required
                    >

                    <input
                        type="text"
                        name="kategori"
                        class="form-control mb-2"
                        placeholder="Kategori"
                        required
                    >

                    <input
                        type="number"
                        name="tahun"
                        class="form-control mb-2"
                        placeholder="Tahun"
                        required
                    >

                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        placeholder="Stok"
                        required
                    >

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button name="tambah" class="btn btn-primary">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include '../layout/tooter.php'; ?>