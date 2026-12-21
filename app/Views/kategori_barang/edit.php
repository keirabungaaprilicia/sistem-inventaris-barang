
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <a href="<?= base_url('kategori_barang') ?>"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali ke Kategori Barang
        </a>

        <h3 class="fw-bold mt-3 mb-1">Edit Kategori Barang</h3>
        <p class="text-muted mb-0">
            Perbarui informasi kategori barang inventaris.
        </p>
    </div>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="<?= base_url('kategori_barang/update/' . $kategori['id_kategori']) ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        ID Kategori
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?= esc($kategori['id_kategori']) ?>"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Kategori
                    </label>

                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           value="<?= esc(old('nama_kategori') ?? $kategori['nama_kategori']) ?>"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Keterangan Kategori
                    </label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="4"><?= esc(old('keterangan') ?? $kategori['keterangan'] ?? '') ?></textarea>
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('kategori_barang') ?>"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
