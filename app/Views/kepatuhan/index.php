<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<!-- Data Table CSS -->
<link href="<?= base_url('vendors/datatables.net-dt/css/jquery.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('vendors/datatables.net-responsive-dt/css/responsive.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header bg-secondary">
            <div class="d-flex justify-content-between">
                <h4 class="text-uppercase font-weight-bold text-white">Data Kepatuhan</h4>
            </div>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-inv alert-inv-success alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-check-circle"></i></span> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="table-wrap">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr class="h6">
                            <th>No</th>
                            <th>Dokumen</th>
                            <th>Frekuensi</th>
                            <th>Cut Off</th>
                            <th>Betejam 1A</th>
                            <th>Betejam 1B</th>
                            <th>Betejam 2A</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($categories as $category): ?>
                            <tr class="table-secondary fw-bold">
                                <td><?= $no++ ?></td>
                                <td colspan="6"><?= esc($category['name']) ?></td>
                            </tr>
                            <?php foreach ($groupedCriterias[$category['id']] ?? [] as $criteria): ?>
                                <tr>
                                    <td></td>
                                    <td class="ps-4">- <?= esc($criteria['name']) ?></td>
                                    <td><?= esc($criteria['frequency']) ?></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php endforeach; ?>

                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts') ?>
<!-- Data Table JavaScript -->
<script src="<?= base_url() ?>vendors/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
<script src="<?= base_url() ?>vendors/jszip/dist/jszip.min.js"></script>
<script src="<?= base_url() ?>vendors/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>vendors/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= base_url() ?>dist/js/dataTables-data.js"></script>
<?= $this->endSection(); ?>