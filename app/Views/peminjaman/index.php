<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h3 class="page-title">Data Peminjaman</h3>
    <p class="page-description">
        Kelola data peminjaman barang oleh karyawan perusahaan.
    </p>
</div>

<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Peminjaman
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Data Peminjaman</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Data peminjaman akan ditampilkan di sini.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
