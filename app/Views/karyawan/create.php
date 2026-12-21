<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Tambah Karyawan</h3>
    <p class="text-muted">Form penambahan data karyawan perusahaan.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-4">Informasi Karyawan</h5>

        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <form action="<?= base_url('karyawan/store') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Karyawan</label>
                <input type="text"
                       name="nama_karyawan"
                       class="form-control"
                       placeholder="Masukkan nama lengkap karyawan"
                       value="<?= old('nama_karyawan') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Divisi</label>
                <select name="divisi" class="form-select" required>
                    <option value="">-- Pilih Divisi --</option>
                    <option value="HRD" <?= old('divisi') == 'HRD' ? 'selected' : '' ?>>HRD</option>
                    <option value="Keuangan" <?= old('divisi') == 'Keuangan' ? 'selected' : '' ?>>Keuangan</option>
                    <option value="Administrasi" <?= old('divisi') == 'Administrasi' ? 'selected' : '' ?>>Administrasi</option>
                    <option value="Operasional" <?= old('divisi') == 'Operasional' ? 'selected' : '' ?>>Operasional</option>
                    <option value="IT" <?= old('divisi') == 'IT' ? 'selected' : '' ?>>IT</option>
                    <option value="Marketing" <?= old('divisi') == 'Marketing' ? 'selected' : '' ?>>Marketing</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="text"
                       name="no_telepon"
                       class="form-control"
                       placeholder="Masukkan nomor telepon"
                       value="<?= old('no_telepon') ?>">
            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('karyawan') ?>"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>
                    Simpan Karyawan
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>
