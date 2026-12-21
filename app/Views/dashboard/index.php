<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Judul Dashboard -->
<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard</h3>
    <p class="text-muted">
        Selamat datang di Sistem Informasi Inventaris Barang.
    </p>
</div>

<!-- Ringkasan Data -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Barang</p>
                        <h2 class="fw-bold mb-0">
                            <?= $totalBarang ?? 0 ?>
                        </h2>
                    </div>

                    <div class="rounded p-3"
                         style="background:#e8eef7;color:#244a7c;">
                        <i class="fs-3 bi bi-box-seam"></i>
                    </div>
                </div>
                <hr>
                <small class="text-muted">Jumlah data barang terdaftar</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Karyawan</p>
                        <h2 class="fw-bold mb-0">
                            <?= $totalKaryawan ?? 0 ?>
                        </h2>
                    </div>

                    <div class="rounded p-3"
                         style="background:#e8f3ed;color:#28734a;">
                        <i class="fs-3 bi bi-people"></i>
                    </div>
                </div>
                <hr>
                <small class="text-muted">Jumlah karyawan terdaftar</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Peminjaman</p>
                        <h2 class="fw-bold mb-0">
                            <?= $totalPeminjaman ?? 0 ?>
                        </h2>
                    </div>

                    <div class="rounded p-3"
                         style="background:#fff1e6;color:#b66b27;">
                        <i class="fs-3 bi bi-clipboard-check"></i>
                    </div>
                </div>
                <hr>
                <small class="text-muted">Jumlah transaksi peminjaman</small>
            </div>
        </div>
    </div>

</div>

<!-- Informasi Sistem -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">Informasi Sistem</h5>
        <p class="text-muted mb-4">
            Ringkasan menu pengelolaan inventaris barang.
        </p>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Menu Pengelolaan</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Data Karyawan</td>
                        <td>Mengelola informasi karyawan perusahaan.</td>
                        <td class="text-end">
                            <a href="<?= base_url('karyawan') ?>"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Data
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Kategori Barang</td>
                        <td>Mengelola kategori inventaris barang.</td>
                        <td class="text-end">
                            <a href="<?= base_url('kategori-barang') ?>"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Data
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Data Barang</td>
                        <td>Mengelola data inventaris barang.</td>
                        <td class="text-end">
                            <a href="<?= base_url('barang') ?>"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Data
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Peminjaman</td>
                        <td>Mengelola transaksi peminjaman barang.</td>
                        <td class="text-end">
                            <a href="<?= base_url('peminjaman') ?>"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Data
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>5</td>
                        <td>Riwayat Barang</td>
                        <td>Melihat catatan perubahan kondisi barang.</td>
                        <td class="text-end">
                            <a href="<?= base_url('riwayat-barang') ?>"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Data
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
