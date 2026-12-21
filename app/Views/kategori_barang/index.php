<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Kategori Barang</h3>
            <p class="text-muted mb-0">
                Kelola kategori barang inventaris perusahaan.
            </p>
        </div>

        <a href="<?= base_url('kategori_barang/create') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Kategori
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID Kategori</th>
                            <th>Nama Kategori</th>
                            <th>Keterangan Kategori</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($kategori)) : ?>
                            <?php foreach ($kategori as $data) : ?>
                                <tr>
                                    <td><?= esc($data['id_kategori']) ?></td>
                                    <td class="fw-semibold">
                                        <?= esc($data['nama_kategori']) ?>
                                    </td>
                                    <td>
                                        <?= esc($data['keterangan'] ?? '-') ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('kategori_barang/edit/' . $data['id_kategori']) ?>"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="<?= base_url('kategori_barang/delete/' . $data['id_kategori']) ?>"
                                              method="post"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-5">
                                    Belum ada data kategori barang.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
