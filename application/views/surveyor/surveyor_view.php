<?php
$this->load->view('layouts/header');
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-center">
                    <h3 class="text-light">Antrean Survey UMKM</h3>
                </div>
            </div>

            <div class="card-body">
                <table class="table table-stripped justify-content-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Pendapatan Bulanan</th>
                            <th>Total Pinjaman</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($pending_loans)): ?>
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada antrean survey</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($pending_loans as $row): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row->name ?></td>
                                    <td><?= $row->address ?></td>
                                    <td><?= $row->monthly_income ?></td>
                                    <td><?= $row->amount ?></td>
                                    <td>
                                        <a href="<?= site_url('surveyor/edit/' . $row->loan_id . '/surveyed') ?>"
                                            class="btn btn-primary"
                                            onclick="return confirm('Yakin untuk mensurvey UMKM ini?')">Survey</a>
                                        <a href="<?= site_url('surveyor/edit/' . $row->loan_id . '/rejected') ?>"
                                            class="btn btn-danger"
                                            onclick="return confirm('Yakin untuk menolak UMKM')">Tolak</a>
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