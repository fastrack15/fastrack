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
                <h4 class="text-uppercase font-weight-bold text-white">Criteria List</h4>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddCriteria">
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
                            <th>Criteria Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($criteria as $item): ?>
                            <tr>
                                <td>
                                    <h6><?= $item['criteria_code'] ?></h6>
                                </td>
                                <td>
                                    <h6><?= $item['name'] ?></h6>
                                </td>
                                <td>
                                    <h6><?= $item['category_name'] ?></h6>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="modal" data-target="#exampleModalEditCriteria-<?= $item['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit User">
                                        <i data-feather="edit"></i>
                                    </button>
                                    <form action="<?= base_url('beranda/criteria/delete/' . $item['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this criteria?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Delete User">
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

<!-- Modal Tambah Criteria-->
<div class="modal fade" id="exampleModalAddCriteria" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD CRITERIA</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('beranda/criteria/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <label for="criteria_code_add">Criteria Code</label>
                    <input type="text" name="criteria_code" id="criteria_code_add" placeholder="e.g., 01" required class="form-control mb-2">
                    <label for="name_add">Name</label>
                    <input type="text" name="name" id="name_add" placeholder="e.g., Criteria Name" required class="form-control mb-2">
                    <label for="category_id_add">Category</label>
                    <select name="category_id" id="category_id_add" required class="form-control mb-2">
                        <option value="" disabled selected>Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-md">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Criteria -->
<?php foreach ($criteria as $item): ?>
    <div class="modal fade" id="exampleModalEditCriteria-<?= $item['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">EDIT CRITERIA</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/criteria/update/' . $item['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="criteria_code-<?= $item['id'] ?>">Criteria Code</label>
                        <input type="text" name="criteria_code" id="criteria_code-<?= $item['id'] ?>" value="<?= $item['criteria_code'] ?>" class="form-control mb-2">
                        <label for="name-<?= $item['id'] ?>">Name</label>
                        <input type="text" name="name" id="name-<?= $item['id'] ?>" value="<?= $item['name'] ?>" class="form-control mb-2">
                        <label for="category_id-<?= $item['id'] ?>">Category</label>
                        <select name="category_id" id="category_id-<?= $item['id'] ?>" class="form-control mb-2">
                            <option value="" disabled selected>Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" <?= $category['id'] == $item['category_id'] ? 'selected' : '' ?>><?= $category['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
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