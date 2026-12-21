<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengelolaan Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 { color: #172b4d; }
        .tambah {
            display: inline-block;
            background: #172b4d;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #172b4d;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Pengelolaan Akun Users</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <p><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>

    <a class="tambah" href="<?= base_url('users/create') ?>">
        + Tambah Akun
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Role</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($user['username']) ?></td>
            <td><?= esc($user['role']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
