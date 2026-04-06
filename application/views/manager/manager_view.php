<?php
$this->load->view('layouts/header');
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header">
                    <h3>Persetujuan Pinjaman</h3>
                </div>

                <div class="card-body">
                    <div class="table d-flex justify-content-center">
                        <table class="table-striped table-hover text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Pendapatan Bulanan</th>
                                    <th>Total Pinjaman</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (empty($surveyed_loans)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada peminjaman yang perlu di setujui!</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1;
                                    foreach ($surveyed_loans as $row): ?>
                                        <tr>
                                            <td>
                                                <?= $no++; ?>
                                            </td>
                                            <td>
                                                <?= $row->name; ?>
                                            </td>
                                            <td>
                                                <?= $row->monthly_income ?>
                                            </td>
                                            <td>
                                                <?= $row->amount ?>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('approval/edit/' . $row->loan_id . '/approved'); ?>"
                                                    class="btn btn-success"
                                                    onclick="return confirm('Yakin untuk menyetujui peminjaman ini?')">Setujui</a>

                                                <a href="<?= site_url('approval/edit/' . $row->loan_id . '/rejected') ?>"
                                                    class="btn btn-danger"
                                                    onclick="return confirm('Yakin untuk menolak peminjaman ini?')">Tolak</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>