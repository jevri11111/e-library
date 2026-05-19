<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
}

$title = 'Laporan';
include '../layout/header.php';
include '../layout/sidebar.php';
?>

<div class="main">

    <div class="topbar">
        <h3>Laporan Peminjaman</h3>
    </div>

    <div class="card-box">

        <div class="mb-3">
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>Nama</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Terlambat</th>
                    <th>Denda</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $no = 1;

                $data = mysqli_query($conn,"
                    SELECT *
                    FROM peminjaman
                    JOIN anggota ON anggota.id=peminjaman.id_anggota
                    JOIN buku ON buku.id=peminjaman.id_buku
                    ORDER BY peminjaman.id DESC
                ");

                while($d = mysqli_fetch_array($data)) :

                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $d['nama']; ?></td>

                    <td><?= $d['judul']; ?></td>

                    <td><?= $d['tanggal_pinjam']; ?></td>

                    <td><?= $d['tanggal_kembali']; ?></td>

                    <td>

                        <span class="badge bg-<?= $d['status'] == 'Dipinjam' ? 'warning' : 'success'; ?>">
                            <?= $d['status']; ?>
                        </span>

                    </td>

                    <td>

                        <?= $d['terlambat']; ?> Hari

                    </td>

                    <td>

                        Rp <?= number_format($d['denda']); ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>