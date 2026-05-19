<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$title = 'Dashboard';
include '../layout/header.php';
include '../layout/sidebar.php';

/* =========================
   HITUNG DATA DASHBOARD
========================= */

// Total Buku   
$total_buku = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM buku")
)['total'];

// Total Anggota
$total_anggota = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota")
)['total'];

// Sedang Dipinjam
$total_pinjam = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dipinjam'")
)['total'];

// Total Transaksi
$total_transaksi = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman")
)['total'];

// Peminjaman terbaru
$peminjaman = mysqli_query($conn, "
    SELECT 
        peminjaman.*,
        anggota.nama,
        buku.judul
    FROM peminjaman
    JOIN anggota ON anggota.id = peminjaman.id_anggota
    JOIN buku ON buku.id = peminjaman.id_buku
    ORDER BY peminjaman.id DESC
    LIMIT 5
");

// Stok buku menipis
$stok_menipis = mysqli_query($conn, "
    SELECT * FROM buku
    WHERE stok <= 2
    ORDER BY stok ASC
");
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

    *{
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    :root{
        --primary:#6366f1;
        --danger:#ef4444;
    }

    .main{
        margin-left:260px;
        padding:30px;
        background:#f8fafc;
        min-height:100vh;
    }

    .topbar-modern {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        background: #ffffff;
        padding: 15px 25px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }

    .admin {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
    }

    .admin span {
        font-weight: 600;
        font-size: 0.9rem;
    }

    .header-title h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .header-title p {
        color: #64748b;
        margin-bottom: 25px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .dashboard-card {
        background: #ffffff;
        padding: 25px;
        border-radius: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
    }

    .card-info h2 {
        font-size: 2rem;
        margin: 0;
        font-weight: 800;
    }

    .card-info p {
        margin-top: 5px;
        color: #64748b;
        font-size: 0.9rem;
    }

    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .blue .icon-box {
        background: #eef2ff;
        color: #6366f1;
    }

    .green .icon-box {
        background: #dcfce7;
        color: #16a34a;
    }

    .orange .icon-box {
        background: #fef3c7;
        color: #d97706;
    }

    .red .icon-box {
        background: #fee2e2;
        color: #dc2626;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
    }

    .box {
        background: #ffffff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 15px rgba(0,0,0,0.05);
    }

    .box-header {
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 15px;
    }

    .box-header h2 {
        font-size: 1.1rem;
        margin: 0;
    }

    .table-modern {
        width: 100%;
        border-collapse: collapse;
    }

    .table-modern th {
        text-align: left;
        padding: 12px;
        font-size: 0.8rem;
        color: #64748b;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-modern td {
        padding: 14px 12px;
        border-bottom: 1px solid #f8fafc;
        font-size: 0.9rem;
    }

    .badge-warning,
    .badge-success {
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-success {
        background: #dcfce7;
        color: #15803d;
    }

    .stok {
        background: #fee2e2;
        color: #b91c1c;
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 700;
        display: inline-block;
        min-width: 35px;
        text-align: center;
    }

    .btn-outline {
        width: 100%;
        padding: 12px;
        background: transparent;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 20px;
        transition: 0.3s;
        text-decoration: none;
        display: block;
        text-align: center;
        color: #1e293b;
    }

    .btn-outline:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .red-btn:hover {
        background: var(--danger);
        border-color: var(--danger);
    }

    @media(max-width:1024px){
        .content-grid{
            grid-template-columns:1fr;
        }

        .main{
            margin-left:0;
            padding:20px;
        }
    }
</style>

<div class="main">

    <div class="topbar-modern">
        <div>
            <h3>Dashboard Admin</h3>
        </div>

        <div class="admin">
            <img src="https://i.pravatar.cc/100" alt="Admin">
            <span>Administrator</span>
        </div>
    </div>

    <div class="header-title">
        <h1>Dashboard Perpustakaan</h1>
        <p>Ringkasan data perpustakaan terbaru.</p>
    </div>

    <!-- CARD -->
    <div class="dashboard-cards">

        <div class="dashboard-card blue">
            <div class="card-info">
                <h2><?= $total_buku; ?></h2>
                <p>Total Buku</p>
            </div>

            <div class="icon-box">
                <i class="fa-solid fa-book"></i>
            </div>
        </div>

        <div class="dashboard-card green">
            <div class="card-info">
                <h2><?= $total_anggota; ?></h2>
                <p>Total Anggota</p>
            </div>

            <div class="icon-box">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="dashboard-card orange">
            <div class="card-info">
                <h2><?= $total_pinjam; ?></h2>
                <p>Sedang Dipinjam</p>
            </div>

            <div class="icon-box">
                <i class="fa-solid fa-right-left"></i>
            </div>
        </div>

        <div class="dashboard-card red">
            <div class="card-info">
                <h2><?= $total_transaksi; ?></h2>
                <p>Total Transaksi</p>
            </div>

            <div class="icon-box">
                <i class="fa-solid fa-arrow-rotate-left"></i>
            </div>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="content-grid">

        <!-- PEMINJAMAN -->
        <div class="box">

            <div class="box-header">
                <h2>Peminjaman Terbaru</h2>
            </div>

            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    while($d = mysqli_fetch_array($peminjaman)) :
                    ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <strong><?= $d['nama']; ?></strong>
                        </td>

                        <td><?= $d['judul']; ?></td>

                        <td><?= date('d M Y', strtotime($d['tanggal_pinjam'])); ?></td>

                        <td>
                            <?php if($d['status'] == 'Dipinjam') : ?>
                                <span class="badge-warning">
                                    Dipinjam
                                </span>
                            <?php else : ?>
                                <span class="badge-success">
                                    Dikembalikan
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                </tbody>
            </table>

            <a href="laporan.php" class="btn-outline">
                Lihat Semua Laporan
            </a>

        </div>

        <!-- STOK MENIPIS -->
        <div class="box">

            <div class="box-header">
                <h2 style="color:var(--danger);">
                    Stok Buku Menipis
                </h2>
            </div>

            <table class="table-modern">

                <tbody>

                    <?php while($s = mysqli_fetch_array($stok_menipis)) : ?>

                    <tr>
                        <td>
                            <?= $s['judul']; ?>
                        </td>

                        <td align="right">
                            <div class="stok">
                                <?= $s['stok']; ?>
                            </div>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

            <a href="buku.php" class="btn-outline red-btn">
                Restok Buku
            </a>

        </div>

    </div>

</div>

<?php include '../layout/tooter.php'; ?> 