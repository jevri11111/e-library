<?php
session_start();
include '../config/koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// CEK ID
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // HAPUS DATA
    mysqli_query($conn,"
        DELETE FROM peminjaman
        WHERE id='$id'
    ");

    // KEMBALI KE HALAMAN
    header("Location: pinjam.php");
    exit;

} 

?>