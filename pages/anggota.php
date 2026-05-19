<?php
ob_start();

session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ==========================
// LOGIKA EDIT
// ==========================

$edit_data = null;

if (isset($_GET['edit'])) {

    $id_edit = intval($_GET['edit']);

    $res_edit = mysqli_query(
        $conn,
        "SELECT * FROM anggota WHERE id='$id_edit'"
    );

    $edit_data = mysqli_fetch_array($res_edit);
}

// ==========================
// LOGIKA SIMPAN
// ==========================

if (isset($_POST['simpan'])) {

    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // UPDATE
    if (!empty($_POST['id_anggota'])) {

        $id = intval($_POST['id_anggota']);

        mysqli_query(
            $conn,
            "UPDATE anggota 
             SET nama='$nama',
                 alamat='$alamat'
             WHERE id='$id'"
        );

    } else {

        // TAMBAH
        mysqli_query(
            $conn,
            "INSERT INTO anggota (nama, alamat)
             VALUES('$nama', '$alamat')"
        );
    }

    header("Location: anggota.php");
    exit;
}

// ==========================
// LOGIKA HAPUS
// ==========================

if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    mysqli_query(
        $conn,
        "DELETE FROM anggota WHERE id='$id'"
    );

    header("Location: anggota.php");
    exit;
}

// ==========================
// INCLUDE LAYOUT
// ==========================

$title = 'Data Anggota';

include '../layout/header.php';
include '../layout/sidebar.php';
?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

    :root {
        --primary: #6366f1;
        --primary-hover: #4f46e5;
        --edit-color: #f59e0b;
        --danger: #ef4444;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-card: #ffffff;
        --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
    }

    .main {
        margin-left: 260px;
        padding: 30px;
        min-height: 100vh;
        background: #f8fafc;
    }

    .topbar-modern {
        margin-bottom: 25px;
    }

    .topbar-modern h2 {
        font-size: 1.7rem;
        font-weight: 700;
        color: var(--text-main);
    }

    .card-box {
        background: var(--bg-card);
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--shadow);
    }

    /* FORM */

    .form-modern {
        display: flex;
        gap: 15px;
        margin-bottom: 35px;
        padding-bottom: 25px;
        border-bottom: 2px dashed #f1f5f9;
        flex-wrap: wrap;
    }

    .form-modern input {
        flex: 1;
        min-width: 200px;
        padding: 12px 18px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
        outline: none;
        transition: 0.3s;
    }

    .form-modern input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .btn-add {
        background: var(--primary);
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-add:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
    }

    .btn-cancel {
        background: #e2e8f0;
        color: #475569;
        text-decoration: none;
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    /* TABLE */

    .table-modern {
        width: 100%;
        border-collapse: collapse;
    }

    .table-modern thead th {
        background: #f8fafc;
        padding: 15px;
        text-align: left;
        font-size: 0.85rem;
        color: var(--text-muted);
        text-transform: uppercase;
        border-bottom: 2px solid #f1f5f9;
    }

    .table-modern tbody td {
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-main);
    }

    .table-modern tbody tr:hover {
        background: #fcfdfe;
    }

    .action-group {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        padding: 8px 14px;
        text-decoration: none;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: 0.3s;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #fff7ed;
        color: #f59e0b;
    }

    .btn-edit:hover {
        background: #f59e0b;
        color: white;
    }

    .btn-delete {
        background: #fef2f2;
        color: #ef4444;
    }

    .btn-delete:hover {
        background: #ef4444;
        color: white;
    }

    @media (max-width: 768px) {

        .main {
            margin-left: 0;
            padding: 20px;
        }

        .form-modern {
            flex-direction: column;
        }

        .btn-add {
            width: 100%;
        }
    }

</style>

<div class="main">

    <div class="topbar-modern">
        <h2>Data Anggota</h2>
    </div>

    <div class="card-box">

        <!-- FORM TAMBAH / EDIT -->

        <form method="POST" class="form-modern">

            <input
                type="hidden"
                name="id_anggota"
                value="<?= $edit_data ? $edit_data['id'] : ''; ?>"
            >

            <input
                type="text"
                name="nama"
                placeholder="Masukkan Nama Lengkap"
                value="<?= $edit_data ? $edit_data['nama'] : ''; ?>"
                required
            >

            <input
                type="text"
                name="alamat"
                placeholder="Masukkan Alamat Tinggal"
                value="<?= $edit_data ? $edit_data['alamat'] : ''; ?>"
                required
            >

            <button
                class="btn-add"
                name="simpan"
                style="<?= $edit_data ? 'background:#f59e0b;' : ''; ?>"
            >

                <i class="fa-solid <?= $edit_data ? 'fa-save' : 'fa-plus'; ?>"></i>

                <?= $edit_data ? 'Simpan Perubahan' : 'Tambah Anggota'; ?>

            </button>

            <?php if ($edit_data) : ?>

                <a href="anggota.php" class="btn-cancel">
                    Batal
                </a>

            <?php endif; ?>

        </form>

        <!-- TABEL -->

        <table class="table-modern">

            <thead>

                <tr>

                    <th width="80">No</th>
                    <th>Nama Lengkap</th>
                    <th>Alamat</th>
                    <th width="220">Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $no = 1;

                $data = mysqli_query(
                    $conn,
                    "SELECT * FROM anggota ORDER BY id DESC"
                );

                while ($d = mysqli_fetch_array($data)) :

                ?>

                <tr>

                    <td>
                        <strong><?= $no++; ?></strong>
                    </td>

                    <td><?= $d['nama']; ?></td>

                    <td>
                        <span style="color: var(--text-muted);">
                            <?= $d['alamat']; ?>
                        </span>
                    </td>

                    <td>

                        <div class="action-group">

                            <a
                                href="?edit=<?= $d['id']; ?>"
                                class="btn-action btn-edit"
                            >
                                <i class="fa-solid fa-pen-to-square"></i>
                                Edit
                            </a>

                            <button
                                type="button"
                                class="btn-action btn-delete"
                                onclick="confirmDelete(<?= $d['id']; ?>)"
                            >
                                <i class="fa-solid fa-trash-can"></i>
                                Hapus
                            </button>

                        </div>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<script>

function confirmDelete(id) {

    Swal.fire({

        title: 'Apakah Anda yakin?',
        text: "Data anggota akan dihapus permanen!",
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',

        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',

        borderRadius: '18px'

    }).then((result) => {

        if (result.isConfirmed) {

            window.location.href = "?hapus=" + id;
        }
    });
}

</script>

<?php include '../layout/tooter.php'; ?>

<?php ob_end_flush(); ?>