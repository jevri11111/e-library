<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
}

$title = 'Pengembalian';
include '../layout/header.php';
include '../layout/sidebar.php';

$denda_per_hari = 1000;

// PROSES PENGEMBALIAN
if(isset($_GET['Dikembalikan'])) {

    $id = $_GET['Dikembalikan'];

    $data = mysqli_query($conn,"
        SELECT * FROM peminjaman
        WHERE id='$id'
    ");

    $d = mysqli_fetch_array($data);

    $tgl_kembali = strtotime($d['tanggal_kembali']);
    $tgl_hari_ini = strtotime(date('Y-m-d'));

    $terlambat = 0;
    $denda = 0;

    if($tgl_hari_ini > $tgl_kembali){
        $selisih = $tgl_hari_ini - $tgl_kembali;
        $terlambat = floor($selisih / (60 * 60 * 24));
        $denda = $terlambat * $denda_per_hari;
    }

    mysqli_query($conn,"
        UPDATE peminjaman
        SET 
            status='Dikembalikan',
            Terlambat='$terlambat',
            denda='$denda'
        WHERE id='$id'
    ");

    header("Location: pengembalian.php");
}
?>

<div class="main">

    <div class="topbar">
        <h3>Data Pengembalian Buku</h3>
    </div>

    <div class="card-box">

        <div class="mb-3">
            <a href="pinjam.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Buku</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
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
                ");

                while($d = mysqli_fetch_array($data)) :

                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $d['nama']; ?></td>

                    <td><?= $d['judul']; ?></td>

                    <td><?= $d['tanggal_kembali']; ?></td>

                    <td>
                        <span class="badge bg-<?= $d['status'] == 'Dipinjam' ? 'warning' : 'success'; ?>">
                            <?= $d['status']; ?>
                        </span>
                    </td>

                    
                       <td>
                    Rp <?= number_format(floatval($d['denda']), 0, ',', '.'); ?>
                       </td>

                    

                    <td>

                        <?php if($d['status'] == 'Dipinjam') : ?>

                        <a href="pengembalian.php?Dikembalikan=<?= $d['id']; ?>"
                           class="btn btn-success btn-sm">
                            Kembalikan
                        </a>

                        <?php else : ?>

                        <button class="btn btn-secondary btn-sm">
                            Selesai
                        </button>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>