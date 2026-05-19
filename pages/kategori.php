<?php
ob_start();

session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// ===============================
// LOGIKA EDIT
// ===============================
$edit_data = null;

if (isset($_GET['edit'])) {

    $id_edit = intval($_GET['edit']);

    $res_edit = mysqli_query($conn,
        "SELECT * FROM kategori WHERE id='$id_edit'"
    );

    $edit_data = mysqli_fetch_array($res_edit);
}

// ===============================
// LOGIKA SIMPAN
// ===============================
if (isset($_POST['simpan'])) {

    $nama_kategori = mysqli_real_escape_string(
        $conn,
        trim($_POST['nama_kategori'])
    );

    if (empty($nama_kategori)) {

        $error = "Nama kategori tidak boleh kosong!";

    } else {

        // UPDATE
        if (!empty($_POST['id_kategori'])) {

            $id = intval($_POST['id_kategori']);

            $result = mysqli_query($conn,
                "UPDATE kategori 
                 SET nama_kategori='$nama_kategori'
                 WHERE id='$id'"
            );

            if ($result) {

                header("Location: kategori.php");
                exit;

            } else {

                $error = "Gagal update kategori!";
            }

        } else {

            // TAMBAH
            $result = mysqli_query($conn,
                "INSERT INTO kategori(nama_kategori)
                 VALUES('$nama_kategori')"
            );

            if ($result) {

                header("Location: kategori.php");
                exit;

            } else {

                $error = "Gagal tambah kategori!";
            }
        }
    }
}

// ===============================
// LOGIKA HAPUS
// ===============================
if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    $hapus = mysqli_query($conn,
        "DELETE FROM kategori WHERE id='$id'"
    );

    if ($hapus) {

        header("Location: kategori.php");
        exit;

    } else {

        $error = "Gagal hapus kategori!";
    }
}

// ===============================
// INCLUDE LAYOUT
// ===============================
$title = 'Kategori Buku';

include '../layout/header.php';
include '../layout/sidebar.php';

?>

<style>

    .main{
        margin-left:260px;
        padding:30px;
        min-height:100vh;
        background:#f8fafc;
    }

    .topbar{
        background:white;
        padding:20px 25px;
        border-radius:16px;
        margin-bottom:25px;
        box-shadow:0 4px 12px rgba(0,0,0,0.05);
    }

    .topbar h3{
        margin:0;
        font-size:1.4rem;
        color:#1e293b;
    }

    .card-box{
        background:white;
        padding:25px;
        border-radius:18px;
        box-shadow:0 4px 12px rgba(0,0,0,0.05);
    }

    /* FORM */

    .form-modern{
        display:flex;
        gap:12px;
        margin-bottom:25px;
        flex-wrap:wrap;
    }

    .form-modern input{
        flex:1;
        min-width:220px;
        padding:12px 15px;
        border:1px solid #cbd5e1;
        border-radius:10px;
        outline:none;
        font-size:.95rem;
    }

    .form-modern input:focus{
        border-color:#6366f1;
        box-shadow:0 0 0 3px rgba(99,102,241,0.1);
    }

    .btn-simpan{
        background:#6366f1;
        color:white;
        border:none;
        padding:12px 22px;
        border-radius:10px;
        cursor:pointer;
        font-weight:600;
        transition:.3s;
    }

    .btn-simpan:hover{
        background:#4f46e5;
    }

    .btn-batal{
        background:#e2e8f0;
        color:#334155;
        text-decoration:none;
        padding:12px 20px;
        border-radius:10px;
        font-weight:600;
    }

    /* TABLE */

    .table-modern{
        width:100%;
        border-collapse:collapse;
    }

    .table-modern th{
        background:#f8fafc;
        padding:14px;
        text-align:left;
        font-size:.85rem;
        color:#64748b;
        border-bottom:2px solid #e2e8f0;
        text-transform:uppercase;
    }

    .table-modern td{
        padding:15px;
        border-bottom:1px solid #f1f5f9;
        color:#334155;
    }

    .table-modern tr:hover{
        background:#f8fafc;
    }

    /* BUTTON AKSI */

    .action-group{
        display:flex;
        gap:8px;
    }

    .btn-edit-sm{
        background:#fff7ed;
        color:#f59e0b;
        padding:7px 12px;
        border-radius:7px;
        text-decoration:none;
        font-size:.85rem;
        font-weight:600;
    }

    .btn-edit-sm:hover{
        background:#f59e0b;
        color:white;
    }

    .btn-delete-sm{
        background:#fef2f2;
        color:#ef4444;
        padding:7px 12px;
        border-radius:7px;
        text-decoration:none;
        font-size:.85rem;
        font-weight:600;
    }

    .btn-delete-sm:hover{
        background:#ef4444;
        color:white;
    }

    /* ALERT */

    .alert{
        padding:14px 15px;
        border-radius:10px;
        margin-bottom:20px;
        font-weight:500;
    }

    .alert-error{
        background:#fef2f2;
        color:#b91c1c;
        border-left:4px solid #ef4444;
    }

</style>

<div class="main">

    <div class="topbar">
        <h3>Kategori Buku</h3>
    </div>

    <div class="card-box">

        <?php if(isset($error)) : ?>

            <div class="alert alert-error">
                <?= $error; ?>
            </div>

        <?php endif; ?>

        <!-- FORM -->

        <form method="POST" class="form-modern">

            <input
                type="hidden"
                name="id_kategori"
                value="<?= $edit_data ? $edit_data['id'] : ''; ?>"
            >

            <input
                type="text"
                name="nama_kategori"
                placeholder="Masukkan nama kategori..."
                value="<?= $edit_data ? $edit_data['nama_kategori'] : ''; ?>"
                required
            >

            <button type="submit" name="simpan" class="btn-simpan">

                <?= $edit_data ? 'Update Kategori' : 'Tambah Kategori'; ?>

            </button>

            <?php if($edit_data) : ?>

                <a href="kategori.php" class="btn-batal">
                    Batal
                </a>

            <?php endif; ?>

        </form>

        <!-- TABLE -->

        <table class="table-modern">

            <thead>

                <tr>

                    <th width="70">No</th>
                    <th>Nama Kategori</th>
                    <th width="180">Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $no = 1;

                $query = mysqli_query($conn,
                    "SELECT * FROM kategori ORDER BY id DESC"
                );

                while($data = mysqli_fetch_array($query)) :

                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td>
                        <strong>
                            <?= $data['nama_kategori']; ?>
                        </strong>
                    </td>

                    <td>

                        <div class="action-group">

                            <a href="?edit=<?= $data['id']; ?>"
                               class="btn-edit-sm">

                                Edit

                            </a>

                            <a href="?hapus=<?= $data['id']; ?>"
                               class="btn-delete-sm"
                               onclick="return confirm('Yakin ingin hapus kategori ini?')">

                                Hapus

                            </a>

                        </div>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../layout/tooter.php'; ?>

<?php ob_end_flush(); ?>