<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h3 class="page-title">Data Barang</h3>
    <p class="page-description">
        Kelola informasi barang dan kondisi inventaris perusahaan.
    </p>
</div>

<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('barang/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Barang
    </a>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID Barang</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah Barang</th>
                        <th>Kondisi Barang</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($barang)) : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($barang as $item) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($item['kode_barang']) ?></td>
                                <td class="fw-semibold">
                                    <?= esc($item['nama_barang']) ?>
                                </td>
                                <td><?= esc($item['nama_kategori'] ?? '-') ?></td>
                                <td><?= esc($item['jumlah_barang']) ?></td>
                                <td><?= esc($item['kondisi_barang']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('barang/edit/' . $item['id_barang']) ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="<?= base_url('barang/delete/' . $item['id_barang']) ?>"
                                          method="post"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data barang.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
