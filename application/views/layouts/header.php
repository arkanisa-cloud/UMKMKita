<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Kita</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendors/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap.min.css') ?>">

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a href="#" class="navbar navbar-brand fw-bold">UMKMKita</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('umkm_profile') ?>">Profil Umkm</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('loan') ?>">Pinjaman</a></li>
                </ul>
                <div class="d-flex">
                    <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger btn-sm">Keluar</a>
                </div>
            </div>
        </div>
    </nav>