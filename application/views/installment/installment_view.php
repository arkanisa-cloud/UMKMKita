<?php $this->load->view('layouts/header'); ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white">Jadwal Cicilan</h5>
                    <a href="<?= site_url('loan') ?>" class="btn btn-sm btn-light">Kembali</a>
                </div>

                <div class="card-body">
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <span>Pastikan membayar tepat waktu! Keterlambatan dikenakan denda <strong>5%</strong>.</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th width="5%">Bulan</th>
                                    <th>Tenggat Waktu</th>
                                    <th>Jumlah Dasar</th>
                                    <th>Denda (5%)</th>
                                    <th>Total Bayar</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($installments as $row): ?>
                                    <tr class="text-center">
                                        <td>
                                            <?= $row->month; ?>
                                        </td>
                                        <td>
                                            <?= date('d M Y', strtotime($row->due_date)); ?>
                                        </td>
                                        <td class="text-start">Rp
                                            <?= number_format($row->base_amount, 0, ',', '.') ?>
                                        </td>
                                        <td class="text-danger text-start">
                                            Rp
                                            <?= number_format($row->penalty_amount, 0, ',', '.'); ?>
                                        </td>
                                        <td class="fw-bold text-start">
                                            Rp
                                            <?= number_format($row->total_amount, 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <?php if ($row->status == 'unpaid'): ?>
                                                <span class='badge bg-warning text-dark'>Belum Bayar</span>
                                            <?php else: ?>
                                                <span class='badge bg-success'>Lunas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row->status == 'unpaid'): ?>
                                                <a href="<?= site_url('installment/pay/' . $row->installment_id . '/' . $row->loan_id) ?>"
                                                    class="btn btn-sm btn-primary w-100"
                                                    onclick="return confirm('Konfirmasi pembayaran cicilan bulan ke-<?= $row->month ?>?')">
                                                    Bayar
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>