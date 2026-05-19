<?php
// Fungsi untuk mendeteksi halaman aktif agar menu menyala
if (!function_exists('active')) {
    function active($page) {
        return basename($_SERVER['PHP_SELF']) === $page ? 'active' : '';
    }
}
?>

<style>
    /* Styling Sidebar Modern */
    .sidebar {
        width: 260px;
        background-color: #1e293b;
        color: #ffffff;
        min-height: 100vh;
        padding: 20px 0;
        position: fixed;
        left: 0;
        top: 0;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 0 25px 30px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 20px;
    }

    .brand-icon {
        font-size: 2rem;
        color: #6366f1;
    }

    .brand h2 {
        font-size: 1.2rem;
        margin: 0;
        letter-spacing: 1px;
    }

    .brand small {
        color: #94a3b8;
    }

    .menu-title {
        padding: 0 25px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar ul li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 25px;
        color: #cbd5e1;
        text-decoration: none;
        transition: 0.3s;
    }

    .sidebar ul li a:hover {
        background-color: rgba(99, 102, 241, 0.1);
        color: #6366f1;
    }

    /* Styling saat Menu Aktif */
    .sidebar ul li.active a {
        background-color: #6366f1;
        color: white;
        border-right: 4px solid #ffffff;
    }

    .sidebar ul li a i {
        width: 20px;
        text-align: center;
    }

    .sidebar ul li {
        margin-bottom: 8px;
    }

    .sidebar ul li.logout a {
        color: #f8fafc;
    }

    .sidebar ul li.logout a:hover {
        background-color: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
</style>

<div class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-book-open"></i>
        </div>
        <div>
            <h2>Perpustakaan</h2>
            <small>Admin Panel</small>
        </div>
    </div>

    <p class="menu-title">Main Menu</p>

    <ul>
        <li class="<?= active('dashboard.php'); ?>">
            <a href="dashboard.php">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
        </li>
        <li class="<?= active('buku.php'); ?>">
            <a href="buku.php">
                <i class="fa-solid fa-book"></i> Data Buku
            </a>
        </li>
        <li class="<?= active('kategori.php'); ?>">
            <a href="kategori.php">
                <i class="fa-solid fa-layer-group"></i> Kategori
            </a>
        </li>
        <li class="<?= active('anggota.php'); ?>">
            <a href="anggota.php">
                <i class="fa-solid fa-users"></i> Data Anggota
            </a>
        </li>

        <p class="menu-title" style="margin-top: 25px; margin-bottom: 10px;">Transaksi</p>

        <li class="<?= active('pinjam.php'); ?>">
            <a href="pinjam.php">
                <i class="fa-solid fa-right-left"></i> Peminjaman
            </a>
        </li>
        <li class="<?= active('pengembalian.php'); ?>">
            <a href="pengembalian.php">
                <i class="fa-solid fa-reply-all"></i> Pengembalian
            </a>
        </li>

        <p class="menu-title" style="margin-top: 25px; margin-bottom: 10px;">Laporan</p>

        <li class="<?= active('laporan.php'); ?>">
            <a href="laporan.php">
                <i class="fa-solid fa-chart-bar"></i> Laporan
            </a>
        </li>

        <li class="logout" style="margin-top: 25px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px;">
            <a href="../auth/logout.php" onclick="return confirm('Yakin ingin keluar?')">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>
    </ul>
</div>
<div class="main-wrapper">