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
                <h4 class="text-uppercase font-weight-bold text-white">Parent Category List</h4>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddParentCategory">
                    <i data-feather="plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('parent-success')): ?>
                <div class="alert alert-inv alert-inv-success alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-check-circle"></i></span> <?= session()->getFlashdata('parent-success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="table-wrap">
                <table id="datable_1" class="table table-hover display pb-30 text-center table-bordered">
                    <thead>
                        <tr class="h6">
                            <th>Category Code</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parentCategories as $category): ?>
                            <tr>
                                <td>
                                    <h6><?= $category['category_code'] ?></h6>
                                </td>
                                <td>
                                    <h6><?= $category['name'] ?></h6>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="modal" data-target="#exampleModalEditParentCategory-<?= $category['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit Category">
                                        <i data-feather="edit"></i>
                                    </button>
                                    <form action="<?= base_url('beranda/category/parent-delete/' . $category['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_id" value="<?= $category['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Delete Category">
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

    <div class="card">
        <div class="card-header bg-secondary">
            <div class="d-flex justify-content-between">
                <h4 class="text-uppercase font-weight-bold text-white">Child Category List</h4>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddChildCategory">
                    <i data-feather="plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('child-success')): ?>
                <div class="alert alert-inv alert-inv-success alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-check-circle"></i></span> <?= session()->getFlashdata('child-success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="table-wrap">
                <table id="datable_2" class="table table-hover display pb-30 text-center table-bordered">
                    <thead>
                        <tr class="h6">
                            <th>Category Code</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($childCategories as $category): ?>
                            <tr>
                                <td>
                                    <h6><?= $category['category_code'] ?></h6>
                                </td>
                                <td>
                                    <h6><?= $category['name'] ?></h6>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="modal" data-target="#exampleModalEditChildCategory-<?= $category['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit Category">
                                        <i data-feather="edit"></i>
                                    </button>
                                    <form action="<?= base_url('beranda/category/child-delete/' . $category['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_id" value="<?= $category['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Delete Category">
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

<!-- Modal Tambah Parent Category-->
<div class="modal fade" id="exampleModalAddParentCategory" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD PARENT CATEGORY</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('beranda/category/parent-store') ?>" method="post">
                    <?= csrf_field() ?>
                    <label for="category_code">Category Code</label>
                    <input type="text" name="category_code" id="category_code" placeholder="e.g., A" required class="form-control mb-2">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" placeholder="Surat Menyurat" required class="form-control mb-2">
                    <div class="form-group mb-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="customCheck1" name="is_parent" value="1">
                            <label class="form-check-label" for="customCheck1">Parent</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input is-divisi" type="checkbox" id="is_divisi_add" name="is_divisi" value="1" data-target="#ruas_id_add">
                            <label class="form-check-label" for="is_divisi_add">Divisi</label>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <select name="ruas_id" id="ruas_id_add" class="form-control mb-2" disabled>
                            <option value="" disabled selected>Select Ruas</option>

                            <?php foreach ($ruas as $r) : ?>
                                <option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-md">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Child Category-->
<div class="modal fade" id="exampleModalAddChildCategory" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD CHILD CATEGORY</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('beranda/category/child-store') ?>" method="post">
                    <?= csrf_field() ?>
                    <label for="category_code">Category Code</label>
                    <input type="text" name="category_code" id="child_category_code" placeholder="e.g., A.1" required class="form-control mb-2">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="child_name" placeholder="Surat Menyurat" required class="form-control mb-2">
                    <div class="form-group mb-2">
                        <label for="parent_id">Parent</label>
                        <select name="parent" id="parent_id" class="form-control mb-2">
                            <option value="" disabled selected>Select Parent</option>
                            <?php foreach ($parentCategories as $p) : ?>
                                <?php if ($p['is_parent'] == 1) : ?>
                                    <option value="<?= $p['id'] ?>"><?= $p['category_code'] ?>. <?= $p['name'] ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-md">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Parent Category-->
<?php foreach ($parentCategories as $category): ?>
    <div class="modal fade" id="exampleModalEditParentCategory-<?= $category['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">EDIT PARENT CATEGORY</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/category/parent-update/' . $category['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="category_code">Category Code</label>
                        <input type="text" name="category_code" id="category_code" class="form-control mb-2" value="<?= $category['category_code'] ?>">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control mb-2" value="<?= $category['name'] ?>">
                        <div class="form-group mb-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="customCheck1" name="is_parent" value="1" <?= $category['is_parent'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="customCheck1">Parent</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input is-divisi" type="checkbox" id="is_divisi_<?= $category['id'] ?>" name="is_divisi" value="1" <?= $category['is_divisi'] ? 'checked' : '' ?> data-target="#ruas_id_<?= $category['id'] ?>">
                                <label class="form-check-label" for="is_divisi_<?= $category['id'] ?>">Divisi</label>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <select name="ruas_id" id="ruas_id_<?= $category['id'] ?>" class="form-control mb-2" <?= $category['is_divisi'] ? '' : 'disabled' ?>>
                                <?php foreach ($ruas as $r) : ?>
                                    <option value="<?= $r['id'] ?>" <?= $category['ruas_id'] == $r['id'] ? 'selected' : '' ?>><?= $r['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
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

<!-- Modal Edit Child Category-->
<?php foreach ($childCategories as $category): ?>
    <div class="modal fade" id="exampleModalEditChildCategory-<?= $category['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">EDIT CHILD CATEGORY</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/category/child-update/' . $category['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="category_code">Category Code</label>
                        <input type="text" name="category_code" id="child_category_code" class="form-control mb-2" value="<?= $category['category_code'] ?>">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="child_name" class="form-control mb-2" value="<?= $category['name'] ?>">
                        <div class="form-group mb-2">
                            <label for="parent_id">Parent</label>
                            <select name="parent" id="parent_id" class="form-control mb-2">
                                <option value="" disabled selected>Select Parent</option>
                                <?php foreach ($parentCategories as $p) : ?>
                                    <?php if ($p['is_parent'] == 1) : ?>
                                        <option value="<?= $p['id'] ?>" <?= $p['id'] == $category['parent'] ? 'selected' : '' ?>><?= $p['category_code'] ?>. <?= $p['name'] ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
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

<script>
    // Handle is_divisi checkbox enabling/disabling corresponding ruas select
    function initDivisiControls(root = document) {
        const toggles = root.querySelectorAll('.is-divisi');
        toggles.forEach(toggle => {
            const targetSelector = toggle.getAttribute('data-target');
            if (!targetSelector) return;
            const selectEl = document.querySelector(targetSelector);
            // initialize state
            if (selectEl) {
                selectEl.disabled = !toggle.checked;
            }
            // attach listener
            toggle.addEventListener('change', function() {
                if (selectEl) {
                    selectEl.disabled = !this.checked;
                    if (!this.checked) selectEl.value = '';
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initDivisiControls();
    });
</script>
<?= $this->endSection(); ?>