<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row g-4">

    <!-- Total Barang -->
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
                <small class="text-muted">
                    Jumlah data barang terdaftar
                </small>
            </div>
        </div>
    </div>

    <!-- Total Karyawan -->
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
                <small class="text-muted">
                    Jumlah karyawan terdaftar
                </small>
            </div>
        </div>
    </div>

    <!-- Total Peminjaman -->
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
                <small class="text-muted">
                    Jumlah transaksi peminjaman
                </small>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
