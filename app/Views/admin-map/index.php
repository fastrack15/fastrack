<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<!-- Data Table CSS -->
<link href="<?= base_url('vendors/datatables.net-dt/css/jquery.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('vendors/datatables.net-responsive-dt/css/responsive.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<!-- Toggles CSS -->
<link href="<?= base_url() ?>vendors/jquery-toggles/css/toggles.css" rel="stylesheet" type="text/css">
<link href="<?= base_url() ?>vendors/jquery-toggles/css/themes/toggles-light.css" rel="stylesheet" type="text/css">

<!-- ION CSS -->
<link href="<?= base_url() ?>vendors/ion-rangeslider/css/ion.rangeSlider.css" rel="stylesheet" type="text/css">
<link href="<?= base_url() ?>vendors/ion-rangeslider/css/ion.rangeSlider.skinHTML5.css" rel="stylesheet" type="text/css">

<!-- select2 CSS -->
<link href="<?= base_url() ?>vendors/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<!-- Pickr CSS -->
<link href="<?= base_url() ?>vendors/pickr-widget/dist/pickr.min.css" rel="stylesheet" type="text/css" />

<!-- Daterangepicker CSS -->
<link href="<?= base_url() ?>vendors/daterangepicker/daterangepicker.css" rel="stylesheet" type="text/css" />

<!-- Custom CSS -->
<link href="<?= base_url() ?>dist/css/style.css" rel="stylesheet" type="text/css">
<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header bg-secondary">
            <div class="d-flex justify-content-between">
                <h4 class="text-uppercase font-weight-bold text-white">Polylines List</h4>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddPolyline">
                    <i data-feather="plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success-polyline')): ?>
                <div class="alert alert-inv alert-inv-success alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-check-circle"></i></span> <?= session()->getFlashdata('success-polyline') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="table-wrap">
                <table id="datable_1" class="table table-hover display pb-30 text-center table-bordered">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Warna</th>
                            <th>file</th>
                            <th>action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($polylines as $polyline) : ?>
                            <tr>
                                <td><?= $polyline['kode_polyline'] ?></td>
                                <td><?= $polyline['warna'] ?></td>
                                <td><?= $polyline['file'] ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="modal" data-target="#exampleModalEditPolyline-<?= $polyline['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit Polyline">
                                        <i data-feather="edit"></i>
                                    </button>
                                    <form action="<?= base_url('beranda/map/polyline/delete/' . $polyline['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this polyline?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Delete Polyline">
                                            <i data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach  ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-secondary">
            <div class="d-flex justify-content-between">
                <h4 class="text-uppercase font-weight-bold text-white">CCTV List</h4>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddMarker">
                    <i data-feather="plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success-marker')): ?>
                <div class="alert alert-inv alert-inv-success alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-check-circle"></i></span> <?= session()->getFlashdata('success-marker') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="table-wrap">
                <table id="datable_2" class="table table-hover display pb-30 text-center table-bordered">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>STA</th>
                            <th>LongLat</th>
                            <th>Stream</th>
                            <th>action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($markers as $marker) : ?>
                            <tr>
                                <td><?= $marker['title'] ?></td>
                                <td><?= $marker['sta'] ?></td>
                                <td><?= $marker['latitude'] ?>, <?= $marker['longitude'] ?></td>
                                <td><?= $marker['stream'] ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="modal" data-target="#exampleModalEditMarker-<?= $marker['id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit Marker">
                                        <i data-feather="edit"></i>
                                    </button>
                                    <form action="<?= base_url('beranda/map/marker/delete/' . $marker['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this marker?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Delete Marker">
                                            <i data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach  ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Modal Tambah Polyline -->
<div class="modal fade" id="exampleModalAddPolyline" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD POLYLINE</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('beranda/map/polyline') ?>" enctype="multipart/form-data" method="post">
                    <?= csrf_field() ?>
                    <label for="nama_ruas">Ruas</label>
                    <select name="nama_ruas" id="nama_ruas" class="form-control mb-2" required>
                        <option value="" disabled selected>Select Ruas</option>
                        <?php foreach ($ruas as $r) : ?>
                            <option value="<?= $r['kode_ruas'] ?>"><?= $r['nama_ruas'] ?></option>
                        <?php endforeach ?>
                    </select>
                    <label for="warna">Color</label>
                    <select name="warna" id="warna" class="form-control mb-2" required>
                        <option value="" disabled selected>Select Color</option>
                        <option value="green">Green</option>
                        <option value="blue">Blue</option>
                    </select>
                    <div class="form-group">
                        <label for="warna">File</label>
                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Upload</span>
                            </div>
                            <div class="form-control text-truncate" data-trigger="fileinput"><i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                            <span class="input-group-append">
                                <span class=" btn btn-primary btn-file"><span class="fileinput-new">Select file</span><span class="fileinput-exists">Change</span>
                                    <input type="file" name="file" accept=".geojson" required>
                                </span>
                                <a href="#" class="btn btn-secondary fileinput-exists" data-dismiss="fileinput">Remove</a>
                            </span>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-md">Upload</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Polyline -->
<?php foreach ($polylines as $polyline): ?>
    <div class="modal fade" id="exampleModalEditPolyline-<?= $polyline['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">EDIT POLYLINE</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/map/polyline/update/' . $polyline['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="nama_ruas">Ruas</label>
                        <select name="nama_ruas" id="nama_ruas" class="form-control mb-2" required>
                            <option value="" disabled selected>Select Ruas</option>
                            <?php foreach ($ruas as $r) : ?>
                                <option value="<?= $r['kode_ruas'] ?>" <?= $r['kode_ruas'] == $polyline['kode_polyline'] ? 'selected' : '' ?>><?= $r['nama_ruas'] ?></option>
                            <?php endforeach ?>
                        </select>
                        <label for="warna">Color</label>
                        <select name="warna" id="warna" class="form-control mb-2" required>
                            <option value="green" <?= ($polyline['warna'] == "green") ? "selected" : "" ?>>Green</option>
                            <option value="blue" <?= ($polyline['warna'] == "blue") ? "selected" : "" ?>>Blue</option>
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

<!-- Modal Tambah Marker -->
<div class="modal fade" id="exampleModalAddMarker" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD MARKER</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('beranda/map/marker') ?>" enctype="multipart/form-data" method="post">
                    <?= csrf_field() ?>
                    <label for="title">Title</label>
                    <input type="text" name="title" id="title" placeholder="e.g., Palembang - Betung 3" required class="form-control mb-2">
                    <label for="sta">STA</label>
                    <input type="text" name="sta" id="sta" placeholder="e.g., 104+500" required class="form-control mb-2">
                    <label for="longlat">Longitude & Latitude</label>
                    <input type="text" name="longlat" id="longlat" placeholder="e.g., 104.500, -2.500" required class="form-control mb-2">
                    <label for="stream">Stream</label>
                    <input type="text" name="stream" id="stream" required class="form-control mb-2">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-md">Upload</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Marker -->
<?php foreach ($markers as $marker): ?>
    <div class="modal fade" id="exampleModalEditMarker-<?= $marker['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">EDIT MARKER</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('beranda/map/marker/update/' . $marker['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" value="<?= $marker['title'] ?>" required class="form-control mb-2">
                        <label for="sta">STA</label>
                        <input type="text" name="sta" id="sta" value="<?= $marker['sta'] ?>" required class="form-control mb-2">
                        <label for="longlat">Longitude & Latitude</label>
                        <input type="text" name="longlat" id="longlat" value="<?= $marker['longitude'] . ', ' . $marker['latitude'] ?>" required class="form-control mb-2">
                        <label for="stream">Stream</label>
                        <input type="text" name="stream" id="stream" value="<?= $marker['stream'] ?>" required class="form-control mb-2">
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