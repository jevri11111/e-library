<?php

session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// AUTO UPDATE STATUS TERLAMBAT
$current_date = date('Y-m-d');

mysqli_query($conn, "
    UPDATE peminjaman 
    SET status='Terlambat'
    WHERE tanggal_kembali < '$current_date'
    AND status='Dipinjam'
");

// TAMBAH PEMINJAMAN
if (isset($_POST['pinjam'])) {

    $id_anggota       = $_POST['id_anggota'];
    $id_buku          = $_POST['id_buku'];
    $tanggal_pinjam   = $_POST['tanggal_pinjam'];
    $tanggal_kembali  = $_POST['tanggal_kembali'];

    mysqli_query($conn,"
        INSERT INTO peminjaman (
            id,
            id_anggota,
            id_buku,
            tanggal_pinjam,
            tanggal_kembali,
            status,
            denda
        ) VALUES (
            '',
            '$id_anggota',
            '$id_buku',
            '$tanggal_pinjam',
            '$tanggal_kembali',
            'Dipinjam',
            '0'
        )
    ");

    header("Location: pinjam.php");
    exit;
}

$title = 'Peminjaman';

include '../layout/header.php';
include '../layout/sidebar.php';

?>

<div class="main">

    <div class="topbar">
        <h3>Data Peminjaman Buku</h3>
    </div>

    <div class="card-box">

        <!-- FORM -->
        <form method="POST" class="row g-3">

            <div class="col-md-3">
                <label class="form-label">Anggota</label>

                <select name="id_anggota" class="form-control" required>

                    <option value="">-- Pilih Anggota --</option>

                    <?php
                    $anggota = mysqli_query($conn,"SELECT * FROM anggota");

                    while($a = mysqli_fetch_array($anggota)) :
                    ?>

                    <option value="<?= $a['id']; ?>">
                        <?= $a['nama']; ?>
                    </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Buku</label>

                <select name="id_buku" class="form-control" required>

                    <option value="">-- Pilih Buku --</option>

                    <?php
                    $buku = mysqli_query($conn,"SELECT * FROM buku");

                    while($b = mysqli_fetch_array($buku)) :
                    ?>

                    <option value="<?= $b['id']; ?>">
                        <?= $b['judul']; ?>
                    </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Tgl Pinjam</label>

                <input type="date"
                       name="tanggal_pinjam"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-2">
                <label class="form-label">Tgl Kembali</label>

                <input type="date"
                       name="tanggal_kembali"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-2 d-flex align-items-end">

                <button name="pinjam"
                        class="btn btn-primary w-100">

                    <i class="fa-solid fa-plus"></i>
                    Pinjam

                </button>

            </div>

        </form>

        <!-- TOMBOL EXPORT -->
        <div class="mt-4 mb-3">

            <a href="generate_pdf.php"
               class="btn btn-success">

                <i class="fa-solid fa-file-pdf"></i>
                Export PDF

            </a>

        </div>

        <!-- TABEL -->
        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>Nama</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    
                    <th width="220">Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $no = 1;

                $data = mysqli_query($conn,"
                    SELECT *
                    FROM peminjaman
                    JOIN anggota 
                    ON anggota.id = peminjaman.id_anggota
                    JOIN buku 
                    ON buku.id = peminjaman.id_buku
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

                        <?php if($d['status'] == 'Dipinjam') : ?>

                            <span class="badge bg-warning">
                                Dipinjam
                            </span>

                        <?php elseif($d['status'] == 'Terlambat') : ?>

                            <span class="badge bg-danger">
                                Terlambat
                            </span>

                        <?php else : ?>

                            <span class="badge bg-success">
                                Dikembalikan
                            </span>

                        <?php endif; ?>

                    </td>

                   

                    <td>

                        

                        <!-- HAPUS -->
                        <a href="hapus_peminjaman.php?id=<?= $d['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">

                            <i class="fa-solid fa-trash"></i>

                        </a>

                        <!-- PENGEMBALIAN -->
                        <?php if($d['status'] == 'Dipinjam' || $d['status'] == 'Terlambat') : ?>

                        <a href="pengembalian.php?Dikembalikan=<?= $d['id']; ?>"
                           class="btn btn-success btn-sm">

                            <i class="fa-solid fa-check"></i>

                        </a>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../layout/footer.php'; ?>