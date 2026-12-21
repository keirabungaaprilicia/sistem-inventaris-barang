<aside class="sidebar">
    <div class="brand">
        INVENTORY SYSTEM
        <small>Sistem Informasi Inventaris Barang</small>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="nav nav-pills flex-column">

        <a href="<?= base_url('dashboard') ?>" class="nav-link">
            <i class="bi bi-grid me-2"></i> Dashboard
        </a>

        <a href="<?= base_url('karyawan') ?>" class="nav-link">
            <i class="bi bi-people me-2"></i> Data Karyawan
        </a>

<a href="<?= base_url('kategori_barang') ?>" class="nav-link">
    <i class="bi bi-tags me-2"></i> Kategori Barang
</a>

        <a href="<?= base_url('barang') ?>" class="nav-link">
            <i class="bi bi-box-seam me-2"></i> Data Barang
        </a>

        <a href="<?= base_url('peminjaman') ?>" class="nav-link">
            <i class="bi bi-clipboard-check me-2"></i> Peminjaman
        </a>

        <a href="<?= base_url('riwayat-barang') ?>" class="nav-link">
            <i class="bi bi-clock-history me-2"></i> Riwayat Barang
        </a>

    </nav>
</aside>
