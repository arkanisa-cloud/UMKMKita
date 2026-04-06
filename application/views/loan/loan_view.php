<?php $this->load->view('layouts/header'); ?>

<div class="container mt-3">
    <div class="page-heading">
        <h3>Pengajuan Pinjaman</h3>
    </div>

    <?php if ($this->session->set_flashdata('success')): ?>
        <div>
            <?= $this->session->flashdata('Success', 'Berhasil mengajukan pinjaman anda!') ?>
        </div>
    <?php endif; ?>
    <?php if ($this->session->set_flashdata('error')): ?>
        <div>
            <?= $this->session->flashdata('Error', 'Gagal mengajukan pinjaman anda!') ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card mt-3 shadow-sm border-0">
                <div class="card-header bg-primary">
                    <h5 class="fw-semibold text-white">Ajukan Pinjaman</h5>
                </div>

                <div class="card-body">
                    <form action="<?= site_url('loan/save') ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nominal Pinjaman</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" class="form-control" name="amount" required
                                    max="<?= $max_amount ?>">
                            </div>
                            <div class="form-text">Batas maksimal nominal
                                <?= number_format($max_amount, '0', ',', '.') ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="form-label fw-bold">Pilih Tenor (bulan)</label>
                            <select class="form-select" name="months" required>
                                <option value="" selected disabled>Pilih Tenor...</option>
                                <option value="3">3 Bulan</option>
                                <option value="6">6 Bulan</option>
                                <option value="12">12 Bulan</option>
                                <option value="24">24 Bulan</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mt-3 shadow-sm border-0">
                <div class="card-header bg-primary">
                    <h5 class="fw-semibold text-light">Riwayat Pinjaman</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-stripedv table-hover">
                            <thead class="text-center">
                                <th>Tanggal</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </thead>

                            <tbody>
                                <?php if (empty($loans)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-4">Belum ada riwayat pinjaman</i>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($loans as $row): ?>
                                        <tr>
                                            <td><?= date('D-M-Y', strtotime($row->created_at)); ?>
                                            <td>
                                            <td>Rp <?= number_format($row->amount, '0', ',', '.'); ?>
                                            <td>
                                            <td>
                                                <?php
                                                $badge = 'bg-secondary';
                                                if ($row->status == 'pending')
                                                    $badge = 'bg-warning text-dark';
                                                if ($row->status == 'surveyed')
                                                    $badge = 'bg-info text-dark';
                                                if ($row->status == 'approved')
                                                    $badge = 'bg-success';
                                                if ($row->status == 'rejected')
                                                    $badge = 'bg-danger';
                                                ?>
                                                <span class="badge <?= $badge; ?>"><?= strtoupper($row->status) ?></span>
                                            </td>
                                            <td><a href="<?= site_url('installment/index/' . $row->loan_id) ?>"
                                                    class="btn btn-sm btn-primary">Lihat Cicilan</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>