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
                <h4 class="text-uppercase font-weight-bold text-white">Place List</h4>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddRuas">
                    <i data-feather="plus"></i>
                </button>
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
                <table id="datable_1" class="table table-hover display pb-30 text-center table-bordered">
                    <thead>
                        <tr class="h6">
                            <th>Name</th>
                            <th>Initial</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($places as $place): ?>
                            <tr>
                                <td>
                                    <h6><?= $place['name'] ?></h6>
                                </td>
                                <td>
                                    <h6><?= $place['initial'] ?></h6>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="modal" data-target="#exampleModalEditRuas-<?= $place['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit Ruas">
                                        <i data-feather="edit"></i>
                                    </button>
                                    <form action="<?= base_url('beranda/ruas/delete/' . $place['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this ruas?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_id" value="<?= $place['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Delete Ruas">
                                            <i data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Ruas-->
<div class="modal fade" id="exampleModalAddRuas" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD RUAS</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('beranda/ruas/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <label for="initial_add">Initial</label>
                    <input type="text" name="initial" id="initial_add" placeholder="e.g., KHCU" required class="form-control mb-2">
                    <label for="name_add">Name</label>
                    <input type="text" name="name" id="name_add" placeholder="Palembang - Betung" required class="form-control mb-2">
                    <label for="description_add">Description</label>
                    <textarea name="description" id="description_add" placeholder="Description" required class="form-control mb-2"></textarea>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="customCheck_add" name="divisi" value="1">
                        <label class="custom-control-label" for="customCheck_add">Divisi</label>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-md">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Ruas-->
<?php foreach ($places as $place): ?>
    <div class="modal fade" id="exampleModalEditRuas-<?= $place['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">EDIT RUAS</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/ruas/update/' . $place['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="initial_edit_<?= $place['id'] ?>">Initial</label>
                        <input type="text" name="initial" id="initial_edit_<?= $place['id'] ?>" placeholder="e.g., KHCU" class="form-control mb-2" value="<?= $place['initial'] ?>">
                        <label for="name_edit_<?= $place['id'] ?>">Name</label>
                        <input type="text" name="name" id="name_edit_<?= $place['id'] ?>" placeholder="Palembang - Betung" class="form-control mb-2" value="<?= $place['name'] ?>">
                        <label for="divisi_edit_<?= $place['id'] ?>">Divisi</label>
                        <label for="description_edit_<?= $place['id'] ?>">Description</label>
                        <textarea name="description" id="description_edit_<?= $place['id'] ?>" placeholder="Description" class="form-control mb-2"><?= $place['description'] ?></textarea>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="customCheck_edit_<?= $place['id'] ?>" name="divisi" value="1" <?= $place['divisi'] == 1 ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="customCheck_edit_<?= $place['id'] ?>">Divisi</label>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-md">Update</button>
                </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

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