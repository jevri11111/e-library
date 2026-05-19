<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit();
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data_peminjaman.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('No', 'Anggota', 'Buku', 'Tgl Pinjam', 'Tgl Kembali', 'Status'));

$no = 1;
$data = mysqli_query($conn, "
    SELECT *
    FROM peminjaman
    JOIN anggota ON anggota.id=peminjaman.id_anggota
    JOIN buku ON buku.id=peminjaman.id_buku
");
while ($d = mysqli_fetch_array($data)) {
    fputcsv($output, array($no++, $d['nama'], $d['judul'], $d['tanggal_pinjam'], $d['tanggal_kembali'], $d['status']));
}
fclose($output);
?>

