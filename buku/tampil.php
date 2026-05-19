<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = 'Data Buku';
include '../layout/header.php';
include '../layout/sidebar.php';

$data = mysqli_query($conn, "
    SELECT b.*, k.nama_kategori
    FROM buku b
    LEFT JOIN kategori k ON b.id_kategori = k.id
");
?>

<div class="main">
    <div class="topbar-modern">
        <h2>Data Buku</h2>
    </div>

    <div class="card-box">
        <div class="table-header">
            <div>
                <h5>Data Buku</h5>
                <p>Kelola semua data buku perpustakaan</p>
            </div>
            <a href="tambah.php" class="btn-add">
                <i class="fa fa-plus"></i> Tambah Buku
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= $row['judul']; ?></strong></td>
                        <td><?= $row['penulis']; ?></td>
                        <td><?= $row['nama_kategori'] ?: '-'; ?></td>
                        <td><?= $row['tahun_terbit']; ?></td>
                        <td><span class="badge-stok"><?= $row['stok']; ?> Buku</span></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_buku']; ?>" class="btn-edit">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id_buku']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <i class="fa fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../layout/tooter.php'; ?>