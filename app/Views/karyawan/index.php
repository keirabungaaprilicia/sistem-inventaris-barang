<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Tombol Tambah Karyawan -->
<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('karyawan/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Karyawan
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

<!-- Tabel Data Karyawan -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Karyawan</th>
                        <th>Divisi</th>
                        <th>No. Telepon</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($karyawan)) : ?>

                        <?php $no = 1; ?>
                        <?php foreach ($karyawan as $item) : ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td class="fw-semibold">
                                    <?= esc($item['nama_karyawan']) ?>
                                </td>

                                <td>
                                    <?= esc($item['divisi']) ?>
                                </td>

                                <td>
                                    <?= esc($item['no_telepon']) ?>
                                </td>

                                <td class="text-center">
                                    <a href="<?= base_url('karyawan/edit/' . $item['id_karyawan']) ?>"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="<?= base_url('karyawan/delete/' . $item['id_karyawan']) ?>"
                                          method="post"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data karyawan ini?')">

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
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                Belum ada data karyawan.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
