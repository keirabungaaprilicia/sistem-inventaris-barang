 <?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .page-heading {
        margin-bottom: 24px;
    }

    .page-heading h4 {
        color: #263449;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #8792a2;
        font-size: 14px;
        margin: 0;
    }

    .employee-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .employee-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .employee-card-header h5 {
        color: #263449;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .employee-card-header p {
        color: #8792a2;
        font-size: 12px;
        margin: 0;
    }

    .btn-add {
        background: #263b60;
        color: #fff;
        border-radius: 7px;
        padding: 10px 15px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-add:hover {
        background: #1b2d4b;
        color: #fff;
    }

    .table-wrapper {
        padding: 15px 20px 20px;
    }

    .employee-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .employee-table thead th {
        background: #f7f9fc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.4px;
        padding: 15px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #e8edf3;
    }

    .employee-table tbody td {
        color: #475569;
        font-size: 13px;
        padding: 16px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f2f5;
    }

    .employee-table tbody tr:last-child td {
        border-bottom: none;
    }

    .employee-table tbody tr:hover {
        background: #f9fbfd;
    }

    .id-label {
        background: #edf2fa;
        color: #263b60;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .employee-name {
        color: #263449;
        font-weight: 600;
    }

    .division-label {
        display: inline-block;
        background: #eef4f1;
        color: #47745b;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .action-btn {
        border-radius: 6px;
        font-size: 12px;
        padding: 7px 10px;
    }

    .empty-data {
        color: #94a3b8 !important;
        padding: 45px 15px !important;
        text-align: center;
    }

    .empty-data i {
        display: block;
        color: #cbd5e1;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .alert {
        border-radius: 8px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .employee-card-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }
    }
</style>

<!-- Judul Halaman -->
<div class="page-heading">
    <h4>Data Karyawan</h4>
    <p>Kelola informasi karyawan yang terdaftar dalam perusahaan.</p>
</div>

<!-- Notifikasi -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        <?= esc(session()->getFlashdata('success')) ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Tabel Karyawan -->
<div class="employee-card">

    <div class="employee-card-header">
        <div>
            <h5>Daftar Karyawan</h5>
            <p>Informasi data karyawan perusahaan</p>
        </div>

        <a href="<?= base_url('karyawan/create') ?>" class="btn-add">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Karyawan
        </a>
    </div>

    <div class="table-wrapper">
        <div class="table-responsive">

            <table class="employee-table">
                <thead>
                    <tr>
                        <th>ID Karyawan</th>
                        <th>Nama Karyawan</th>
                        <th>Divisi</th>
                        <th>No. Telepon</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($karyawan)) : ?>

                        <?php foreach ($karyawan as $data) : ?>
                            <tr>
                                <td>
                                    <span class="id-label">
                                        <?= esc($data['id_karyawan']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="employee-name">
                                        <?= esc($data['nama_karyawan']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="division-label">
                                        <?= esc($data['divisi']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= esc($data['no_telepon'] ?? '-') ?>
                                </td>

                                <td>
                                    <a href="<?= base_url('karyawan/edit/' . $data['id_karyawan']) ?>"
                                       class="btn btn-warning action-btn">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="<?= base_url('karyawan/delete/' . $data['id_karyawan']) ?>"
                                          method="post"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data karyawan ini?')">

                                        <?= csrf_field() ?>

                                        <button type="submit" class="btn btn-danger action-btn">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="empty-data">
                                <i class="bi bi-people"></i>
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