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
                <h4 class="text-uppercase font-weight-bold text-white">Users List</h4>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddUser">
                    <i data-feather="user-plus"></i>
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
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <h6><?= $user['name'] ?></h6>
                                </td>
                                <td>
                                    <?php if ($user['role'] == 'admin'): ?>
                                        <h6><span class="badge-pill badge-success text-uppercase">Admin</span></h6>
                                    <?php else: ?>
                                        <h6><span class="badge-pill badge-primary text-uppercase">User</span></h6>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-target="#exampleModalReset-<?= $user['id'] ?>" data-toggle="tooltip" data-placement="top" title="Reset Password">
                                        <i data-feather="lock"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-target="#exampleModalRuas-<?= $user['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit Ruas">
                                        <i data-feather="map-pin"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="modal" data-target="#exampleModalEditUser-<?= $user['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit User">
                                        <i data-feather="edit"></i>
                                    </button>
                                    <form action="<?= base_url('beranda/user/delete/' . $user['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_id" value="<?= $user['id'] ?>">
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

<!-- Modal Tambah User-->
<div class="modal fade" id="exampleModalAddUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD USER</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('beranda/user/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <label for="name_add">Name</label>
                    <input type="text" name="name" id="name_add" placeholder="e.g., Andi Hutama" required class="form-control mb-2">
                    <label for="username_add">Username</label>
                    <input type="text" name="username" id="username_add" placeholder="andi123" required class="form-control mb-2">
                    <label for="email_add">Email</label>
                    <input type="email" name="email" id="email_add" placeholder="andi@example.com" required class="form-control mb-2">
                    <label for="password_add">Password</label>
                    <input type="text" name="password" id="password_add" placeholder="Password" required class="form-control mb-2">
                    <label for="role_add">Role</label>
                    <select name="role" id="role_add" class="form-control mb-2" required>
                        <option value="" disabled selected>Select role</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                    <label for="ruas_id">Selected Ruas</label>
                    <div class="form-group mb-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-left" type="button" id="dropdownRuasAdd" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Select Ruas
                            </button>
                            <div class="dropdown-menu p-3" aria-labelledby="dropdownRuasAdd" style="max-height:220px; overflow:auto; width:100%;">
                                <?php foreach ($ruas as $r): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="ruas_id[]" value="<?= $r['id'] ?>" id="ruas_add_<?= $r['id'] ?>">
                                        <label class="form-check-label" for="ruas_add_<?= $r['id'] ?>"><?= $r['name'] ?> (<?= $r['initial'] ?>)</label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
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
<?php foreach ($users as $user): ?>
    <div class="modal fade" id="exampleModalRuas-<?= $user['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">Ruas</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/user/ruas') ?>/<?= $user['id'] ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                        <div class="form-group mb-2">
                            <div style="max-height:220px; overflow-y:auto; border:1px solid #e9ecef; padding:8px; border-radius:4px;">
                                <?php
                                $selectedRuas = !empty($user['ruas_id']) ? explode(',', $user['ruas_id']) : [];
                                $selectedRuas = array_map('intval', $selectedRuas);
                                ?>
                                <?php foreach ($ruas as $r): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="ruas_id[]" value="<?= $r['id'] ?>" id="ruas_<?= $user['id'] . '_' . $r['id'] ?>" <?= in_array($r['id'], $selectedRuas) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="ruas_<?= $user['id'] . '_' . $r['id'] ?>"><?= $r['name'] ?> (<?= $r['initial'] ?>)</label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary btn-md">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Modal Edit User-->
<?php foreach ($users as $user): ?>
    <div class="modal fade" id="exampleModalEditUser-<?= $user['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">EDIT USER</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/user/update') ?>/<?= $user['id'] ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="name_edit_<?= $user['id'] ?>">Name</label>
                        <input type="text" name="name" id="name_edit_<?= $user['id'] ?>" class="form-control mb-2" value="<?= $user['name'] ?>">
                        <label for="username_edit_<?= $user['id'] ?>">Username</label>
                        <input type="text" name="username" id="username_edit_<?= $user['id'] ?>" class="form-control mb-2" value="<?= $user['username'] ?>">
                        <label for="email_edit_<?= $user['id'] ?>">Email</label>
                        <input type="email" name="email" id="email_edit_<?= $user['id'] ?>" class="form-control mb-2" value="<?= $user['email'] ?>">
                        <label for="phone_edit_<?= $user['id'] ?>">Phone</label>
                        <input type="text" name="phone_number" id="phone_edit_<?= $user['id'] ?>" class="form-control mb-2" value="<?= $user['phone_number'] ?>">
                        <label for="role_edit_<?= $user['id'] ?>">Role</label>
                        <select name="role" id="role_edit_<?= $user['id'] ?>" class="form-control mb-2">
                            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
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

<!-- Modal Reset Password-->
<?php foreach ($users as $user): ?>
    <div class="modal fade" id="exampleModalReset-<?= $user['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">Reset Password</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/user/reset') ?>/<?= $user['id'] ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="password_reset_<?= $user['id'] ?>">Password</label>
                        <input type="text" name="password" id="password_reset_<?= $user['id'] ?>" placeholder="Password" class="form-control mb-2">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-md">Reset</button>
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