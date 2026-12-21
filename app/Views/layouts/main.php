<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Inventory System') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #263247;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172b4d;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            color: white;
        }
        .brand {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 40px;
        }
        .brand small {
            display: block;
            font-size: 11px;
            font-weight: normal;
            color: #aebbd0;
            margin-top: 7px;
        }
        .menu-title {
            font-size: 11px;
            color: #9eacc2;
            margin-bottom: 15px;
        }
        .sidebar .nav-link {
            color: #dce4ef;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 7px;
            font-size: 14px;
        }
        .sidebar .nav-link:hover {
            background: #29466f;
            color: white;
        }
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-navbar {
            background: white;
            padding: 18px 30px;
            border-bottom: 1px solid #e8ebf0;
        }
        .main-content {
            padding: 30px;
            flex: 1;
        }
        .card { border-radius: 10px; }
        .footer {
            background: white;
            border-top: 1px solid #e8ebf0;
            text-align: center;
            padding: 17px;
            color: #8791a1;
            font-size: 12px;
        }
        @media (max-width: 768px) {
            .sidebar { width: 190px; }
            .main-wrapper { margin-left: 190px; }
            .main-content { padding: 15px; }
        }
    </style>
</head>
<body>

    <?= $this->include('templates/sidebar') ?>

    <div class="main-wrapper">

        <?= $this->include('templates/navbar') ?>

        <main class="main-content">
            <?= $this->renderSection('content') ?>
        </main>

        <?= $this->include('templates/footer') ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
