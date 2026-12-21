<?php
$kategori = $kategori ?? [];
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h3 class="page-title">Tambah Barang</h3>
    <p class="page-description">
        Tambahkan informasi barang inventaris perusahaan.
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('barang/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Barang</label>
                <input
                    type="text"
                    name="kode_barang"
                    class="form-control"
                    placeholder="Masukkan kode barang"
                    value="<?= old('kode_barang') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Barang</label>
                <input
                    type="text"
                    name="nama_barang"
                    class="form-control"
                    placeholder="Masukkan nama barang"
                    value="<?= old('nama_barang') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori Barang</label>
                <select name="id_kategori" class="form-select" required>
                    <option value="">Pilih Kategori Barang</option>

                    <?php foreach ($kategori as $item) : ?>
                        <option
                            value="<?= esc($item['id_kategori']) ?>"
                            <?= old('id_kategori') == $item['id_kategori'] ? 'selected' : '' ?>
                        >
                            <?= esc($item['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Barang</label>
                <input
                    type="number"
                    name="jumlah_barang"
                    class="form-control"
                    placeholder="Masukkan jumlah barang"
                    min="0"
                    value="<?= old('jumlah_barang') ?>"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Kondisi Barang</label>
                <select name="kondisi_barang" class="form-select" required>
                    <option value="">Pilih Kondisi Barang</option>
                    <option value="baik" <?= old('kondisi_barang') == 'baik' ? 'selected' : '' ?>>
                        Baik
                    </option>
                    <option value="rusak" <?= old('kondisi_barang') == 'rusak' ? 'selected' : '' ?>>
                        Rusak
                    </option>
                    <option value="hilang" <?= old('kondisi_barang') == 'hilang' ? 'selected' : '' ?>>
                        Hilang
                    </option>
                </select>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('barang') ?>" class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

<?= $this->endSection() ?>
