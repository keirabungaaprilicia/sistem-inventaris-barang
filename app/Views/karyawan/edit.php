<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="mb-4">
        <a href="<?= base_url('karyawan') ?>"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Karyawan
        </a>

        <h3 class="fw-bold mt-3 mb-1">Edit Karyawan</h3>
        <p class="text-muted mb-0">
            Perbarui informasi data karyawan.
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

            <form action="<?= base_url('karyawan/update/' . $karyawan['id_karyawan']) ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        ID Karyawan
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="<?= esc($karyawan['id_karyawan']) ?>"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Karyawan
                    </label>

                    <input type="text"
                           name="nama_karyawan"
                           class="form-control"
                           value="<?= old('nama_karyawan', $karyawan['nama_karyawan']) ?>"
                           placeholder="Masukkan nama karyawan"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Divisi
                    </label>

                    <?php
                    $daftarDivisi = [
                        'HRD',
                        'Keuangan',
                        'Administrasi',
                        'Operasional',
                        'IT',
                        'Marketing'
                    ];
                    ?>

                    <select name="divisi" class="form-select" required>
                        <option value="">-- Pilih Divisi --</option>

                        <?php foreach ($daftarDivisi as $namaDivisi) : ?>
                            <option value="<?= esc($namaDivisi) ?>"
                                <?= old('divisi', $karyawan['divisi']) == $namaDivisi ? 'selected' : '' ?>>
                                <?= esc($namaDivisi) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        No. Telepon
                    </label>

                    <input type="text"
                           name="no_telepon"
                           class="form-control"
                           value="<?= old('no_telepon', $karyawan['no_telepon']) ?>"
                           placeholder="Masukkan nomor telepon">
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= base_url('karyawan') ?>"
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