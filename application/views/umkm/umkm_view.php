<?php
$this->load->view('layouts/header');
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Informasi Profil UMKM</h5>
                    <a href="<?= site_url('umkm_profile/edit') ?>" class="btn btn-sm btn-light">Edit Profil</a>
                </div>

                <div class="card-body">
                    <?php if ($this->session->flashdata('message')): ?>
                        <div class="alert alert-success">
                            <?= $this->session->flashdata('message') ?>
                        </div>
                    <?php endif; ?>
                        
                    <div class="row mb-3">
                        <div class="col-md-4 text-muted fw-bold">Nama Usaha</div>
                        <div class="col-md-8 fs-5"><?= htmlspecialchars($profile->name) ?></div>
                    </div>
                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted fw-bold">Alamat Lengkap</div>
                        <div class="col-md-8"><?= nl2br(htmlspecialchars($profile->address)) ?></div>
                    </div>
                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted fw-bold">Pendapatan Bulanan</div>
                        <div class="col-md-8">
                            <span class="badge bg-success" style="font-size: 16px;">
                                Rp <?= number_format($profile->monthly_income, 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>

                    <?php if (!empty($profile->document_file)): ?>
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-4 text-muted fw-bold">Dokumen Legalitas</div>
                            <div class="col-md-8">
                                <a href="<?= base_url('assets/uploads/documents/' . $profile->document_file) ?>"
                                    target="_blank" class="btn btn-outline-info btn-sm">Lihat Dokumen</a>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>