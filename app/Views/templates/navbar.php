
<?php
$halaman = [
    'Dashboard' => 'Ringkasan informasi inventaris barang perusahaan.',
    'Data Karyawan' => 'Kelola informasi karyawan yang terdaftar dalam perusahaan.',
    'Kategori Barang' => 'Kelola kategori barang inventaris perusahaan.',
    'Data Barang' => 'Kelola informasi barang dan kondisi inventaris perusahaan.',
    'Peminjaman' => 'Kelola data peminjaman barang oleh karyawan.',
    'Riwayat Barang' => 'Lihat riwayat peminjaman dan pengembalian barang.'
];

$judul = $title ?? 'Dashboard';
?>

<nav class="top-navbar">
    <div>
        <h5 class="navbar-title mb-1">
            <?= esc($judul) ?>
        </h5>
        <small class="navbar-subtitle">
            <?= esc($halaman[$judul] ?? 'Kelola informasi inventaris perusahaan.') ?>
        </small>
    </div>
</nav>
