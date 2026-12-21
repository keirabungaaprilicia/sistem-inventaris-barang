<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Judul Halaman -->
<div class="page-header">
    <h3 class="page-title">Data Kategori Barang</h3>
    <p class="page-description">
        Kelola kategori barang inventaris perusahaan.
    </p>
</div>

<!-- Tombol Tambah -->
<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('kategori_barang/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Kategori
    </a>
</div>

<!-- Notifikasi -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabel Kategori -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="100">ID Kategori</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan Kategori</th>
                        <th width="130" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($kategori)) : ?>

                        <?php foreach ($kategori as $item) : ?>
                            <tr>
                                <td>
                                    <?= esc($item['id_kategori']) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= esc($item['nama_kategori']) ?>
                                </td>

                                <td>
                                    <?= esc($item['keterangan']) ?>
                                </td>

                                <td class="text-center">

                                    <a href="<?= base_url('kategori_barang/edit/' . $item['id_kategori']) ?>"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="<?= base_url('kategori_barang/delete/' . $item['id_kategori']) ?>"
                                          method="post"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                        <?= csrf_field() ?>

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-grid fs-3 d-block mb-2"></i>
                                Belum ada data kategori barang.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
