<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "UPDATE buku SET
        judul='$_POST[judul]',
        penulis='$_POST[penulis]',
        penerbit='$_POST[penerbit]',
        tahun_terbit='$_POST[tahun]',
        stok='$_POST[stok]'
        WHERE id_buku='$_POST[id]'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='tampil.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Buku</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#f1f5f9;
    padding:40px;
}

/* CARD */

.card{
    width:700px;
    margin:auto;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

/* HEADER */

.card-header{
    background:linear-gradient(135deg,#2563eb,#1e3a8a);
    color:white;
    padding:25px;
}

.card-header h2{
    font-size:28px;
}

/* BODY */

.card-body{
    padding:30px;
}

/* FORM */

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#334155;
}

input{
    width:100%;
    padding:14px;
    border:1px solid #cbd5e1;
    border-radius:10px;
    font-size:15px;
}

input:focus{
    outline:none;
    border-color:#2563eb;
}

/* GRID */

.row{
    display:flex;
    gap:20px;
}

.col{
    width:50%;
}

/* BUTTON */

.button-group{
    margin-top:30px;
    display:flex;
    gap:10px;
}

.btn{
    padding:12px 20px;
    border:none;
    border-radius:10px;
    color:white;
    cursor:pointer;
    text-decoration:none;
    font-size:15px;
}

.btn-update{
    background:#2563eb;
}

.btn-update:hover{
    background:#1d4ed8;
}

.btn-back{
    background:#64748b;
}

.btn-back:hover{
    background:#475569;
}

.icon{
    margin-right:8px;
}

</style>

</head>

<body>

<div class="card">

    <div class="card-header">

        <h2>
            <i class="fa fa-book icon"></i>
            Edit Data Buku
        </h2>

    </div>

    <div class="card-body">

        <form method="POST">

            <input
            type="hidden"
            name="id"
            value="<?= $row['id_buku']; ?>">

            <div class="form-group">

                <label>Judul Buku</label>

                <input
                type="text"
                name="judul"
                value="<?= $row['judul']; ?>"
                required>

            </div>

            <div class="form-group">

                <label>Penulis</label>

                <input
                type="text"
                name="penulis"
                value="<?= $row['penulis']; ?>"
                required>

            </div>

            <div class="form-group">

                <label>Penerbit</label>

                <input
                type="text"
                name="penerbit"
                value="<?= $row['penerbit']; ?>"
                required>

            </div>

            <div class="row">

                <div class="col">

                    <div class="form-group">

                        <label>Tahun Terbit</label>

                        <input
                        type="number"
                        name="tahun"
                        value="<?= $row['tahun_terbit']; ?>"
                        required>

                    </div>

                </div>

                <div class="col">

                    <div class="form-group">

                        <label>Stok Buku</label>

                        <input
                        type="number"
                        name="stok"
                        value="<?= $row['stok']; ?>"
                        required>

                    </div>

                </div>

            </div>

            <div class="button-group">

                <button
                type="submit"
                name="update"
                class="btn btn-update">

                    <i class="fa fa-save icon"></i>
                    Update

                </button>

                <a
                href="tampil.php"
                class="btn btn-back">

                    <i class="fa fa-arrow-left icon"></i>
                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>