<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<!-- Data Table CSS -->
<link href="<?= base_url('vendors/datatables.net-dt/css/jquery.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('vendors/datatables.net-responsive-dt/css/responsive.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<!-- select2 CSS -->
<link href="<?= base_url('vendors/select2/dist/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
<style>
    /* Small helper to provide a maximum width for truncated table cells.
   Uses Bootstrap's .text-truncate on an inner block to show ellipsis. */
    .td-truncate {
        max-width: 220px;
    }

    .td-truncate--small {
        max-width: 200px;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header bg-secondary">
            <div class="d-flex justify-content-between">
                <h4 class="text-uppercase font-weight-bold text-white">Documents List</h4>
                <div class="div">
                    <button type="button" id="addAllToCartBtn"
                        class="btn btn-sm btn-primary"
                        style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: white;" data-toggle="tooltip" data-placement="top" title="Button Add All Documents to Cart">
                        <i data-feather="plus-square"></i>
                    </button>
                    <div class="position-relative d-inline-block">
                        <button type="button" id="openCartBtn"
                            class="btn btn-sm btn-primary position-relative ml-5"
                            data-toggle="modal"
                            data-target="#cartModal"
                            style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;"
                            data-toggle="tooltip" data-placement="top" title="Button Download Cart">
                            <i data-feather="download-cloud"></i>
                            <span id="cartCount"
                                class="badge badge-light position-absolute"
                                style="top: -8px; right: -6px; font-size: 0.75rem; padding: 0.3em 0.45em;">
                                0
                            </span>
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-primary ml-5" data-toggle="modal" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2); color: antiquewhite;" data-target="#exampleModalAddDocument" data-toggle="tooltip" data-placement="top" title="Button Upload Document">
                        <i data-feather="upload-cloud"></i>
                    </button>
                </div>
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
            <div class="row mb-3">
                <div class="col-md-12">
                    <form method="get" class="form-inline">
                        <div class="form-row w-100 mb-2">
                            <div class="col-md-2">
                                <select name="ruas_filter" id="ruas_filter" class="form-control w-100" data-toggle="tooltip" data-placement="top" title="Filter berdasarkan 'Place'">
                                    <option value="">-- All places --</option>
                                    <?php foreach ($places as $place): ?>
                                        <option value="<?= $place['id'] ?>"><?= esc($place['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="category_filter" id="category_filter" class="form-control w-100" data-toggle="tooltip" data-placement="top" title="Filter berdasarkan 'category'">
                                    <option value="">-- All categories --</option>
                                    <?php foreach ($categories as $parent): ?>
                                        <?php if (!empty($parent['children'])): ?>
                                            <optgroup label="<?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?>">
                                                <?php foreach ($parent['children'] as $child): ?>
                                                    <option value="<?= $child['id'] ?>">
                                                        <?= esc($child['category_code']) ?>. <?= esc($child['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        <?php else: ?>
                                            <option value="<?= $parent['id'] ?>">
                                                <?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="criteria_filter" id="criteria_filter" class="form-control w-100" data-toggle="tooltip" data-placement="top" title="Filter berdasarkan 'Criteria'">
                                    <option value="">-- All criteria --</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="tags_filter[]" id="input_tags_filter" class="form-control" multiple="multiple" data-toggle="tooltip" data-placement="top" title="Filter berdasarkan 'Tags'">
                                </select>
                            </div>
                            <div class="col-md-1 text-right">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="table-wrap">
                <table id="datable_1" class="table table-hover display pb-30 text-center table-bordered">
                    <thead style="background-color: #e0e3e4;">
                        <tr class="h6">
                            <th>Action</th>
                            <th>Subject</th>
                            <th>Filename</th>
                            <th>Type</th>
                            <th>Place</th>
                            <th>Document Date</th>
                            <th>Filesize</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <tr data-place-id="<?= esc($document['ruas_id']) ?>" data-category-id="<?= esc($document['category_id']) ?>" data-criteria-id="<?= esc($document['criteria_id']) ?>" data-subject="<?= esc($document['subject']) ?>" data-filename="<?= esc($document['filename']) ?>">
                                <td>
                                    <button class="btn btn-xs btn-icon btn-icon-circle btn-secondary btn-xs" data-toggle="modal" data-target="#exampleModalReview-<?= esc($document['id']) ?>"><span class="btn-icon-wrap"><i data-feather="eye" style="width: 15px;"></i></span></button>

                                    <button class="btn btn-xs btn-icon btn-icon-circle btn-secondary btn-xs copy-preview-btn" data-preview="<?= base_url('preview/' . esc($document['id'])) ?>" type="button"><span class="btn-icon-wrap"><i data-feather="link-2" style="width: 15px;"></i></span></button>

                                    <button type="button" class="btn btn-xs btn-icon btn-icon-circle btn-secondary add-to-cart-btn" data-id="<?= esc($document['id']) ?>" data-filename="<?= esc($document['filename']) ?>" title="Add to cart"><span class="btn-icon-wrap"><i data-feather="plus-circle" style="width: 15px;"></i></span></button>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-xs btn-icon btn-icon-circle btn-secondary" type="button" id="moreDropdown-<?= esc($document['id']) ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span class="btn-icon-wrap"><i data-feather="more-horizontal" style="width: 15px;"></i></span>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="moreDropdown-<?= esc($document['id']) ?>">
                                            <button class="dropdown-item" data-toggle="modal" data-target="#exampleModalDetail-<?= esc($document['id']) ?>">Detail</button>
                                            <?php if ($currentUser['id'] == $document['upload_by'] || $currentUser['role'] == 'admin'): ?>
                                                <a class="dropdown-item" href="<?= base_url('beranda/document/edit/' . esc($document['id'])) ?>">Edit</a>
                                                <div class="dropdown-divider"></div>
                                                <form action="<?= base_url('beranda/document/delete/' . $document['id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this document?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="_id" value="<?= $document['id'] ?>">
                                                    <button type="submit" class="text-danger dropdown-item text-danger">
                                                        Delete
                                                    </button>
                                                </form>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="td-truncate align-middle">
                                    <div class="text-truncate text-left" data-toggle="tooltip" data-placement="top" title="<?= esc($document['subject']) ?>">
                                        <?= esc($document['subject']) ?>
                                    </div>
                                </td>
                                <td class="td-truncate align-middle">
                                    <div class="text-truncate text-left" data-toggle="tooltip" data-placement="top" title="<?= esc($document['filename']) ?>">
                                        <?= esc($document['filename']) ?>
                                    </div>
                                </td>
                                <td>
                                    <?= esc($document['filetype']) ?>
                                </td>
                                <td class="td-truncate--small align-middle">
                                    <div class="text-truncate text-left" data-toggle="tooltip" data-placement="top" title="<?= esc($document['ruas_name']) ?>">
                                        <?= esc($document['ruas_name']) ?>
                                    </div>
                                </td>
                                <td>
                                    <?= date('d-m-Y', strtotime($document['document_date'])) ?>
                                </td>
                                <td>
                                    <?= format_filesize($document['filesize']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <!-- DataTables will provide pagination; server pager removed to avoid duplicate pagination UI -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Document-->
<div class="modal fade" id="exampleModalAddDocument" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title font-weight-bold">ADD DOCUMENT</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="document-form" action="<?= base_url('beranda/document/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <label for="subject">Subject</label>
                    <input type="text" class="form-control" id="subject" name="subject" required>
                    <label for="document_date" class="mt-3">Document Date</label>
                    <input type="date" class="form-control" id="document_date" name="document_date" max="<?= date('Y-m-d') ?>" required>
                    <label for="place" class="mt-3">Place</label>
                    <select name="place" id="place" class="form-control" required>
                        <option value="" disabled selected>-- Select Place --</option>
                        <?php foreach ($places as $place): ?>
                            <option value="<?= $place['id'] ?>"><?= esc($place['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="category" class="mt-3">Category</label>
                    <select name="category" id="category" class="form-control" required>
                        <option value="" disabled selected>-- Select Category --</option>
                        <?php foreach ($categories as $parent): ?>
                            <?php if (!empty($parent['children'])): ?>
                                <optgroup label="<?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?>">
                                    <?php foreach ($parent['children'] as $child): ?>
                                        <option value="<?= $child['id'] ?>"><?= esc($child['category_code']) ?>. <?= esc($child['name']) ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php else : ?>
                                <option value="<?= $parent['id'] ?>"><?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?></option>
                            <?php endif ?>
                        <?php endforeach; ?>
                    </select>
                    <label for="criteria" class="mt-3">Criteria</label>
                    <select name="criteria" id="criteria" class="form-control" required>
                        <option value="" disabled selected>-- Select Criteria --</option>
                    </select>
                    <label for="hardcopy" class="mt-3">Hardcopy</label>
                    <select name="hardcopy" id="hardcopy" class="form-control" required>
                        <option value="" disabled selected>-- Select Hardcopy --</option>
                        <?php foreach ($hardcopies as $hardcopy): ?>
                            <option value="<?= $hardcopy['id'] ?>"><?= esc($hardcopy['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="position" class="mt-3">Position</label>
                    <input type="text" class="form-control" id="position" name="position" required>
                    <label for="description" class="mt-3">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    <label for="input_tags" class="mt-3">Tags</label>
                    <select id="input_tags" class="form-control" name="tags[]" multiple="multiple">
                    </select>
                    <label for="input_file" class="mt-3">Input File</label>
                    <!-- Removed classic file input; use Resumable single-button picker -->
                    <div id="file_input_group" class="mb-2">
                        <div class="custom-file">
                            <input type="file" id="resumable-file-input" class="custom-file-input" multiple>
                            <label class="custom-file-label" for="resumable-file-input">Choose file</label>
                        </div>
                        <small class="form-text text-muted">Files will be uploaded in chunks and you will see progress for each file.</small>
                    </div>
                    <!-- Resumable upload UI -->
                    <div id="resumable-ui" class="mt-3" style="display:none;">
                        <div id="resumable-filename" class="mb-1 font-weight-bold"></div>
                        <div class="progress">
                            <div id="resumable-progress-bar" class="progress-bar" role="progressbar" style="width: 0%">0%</div>
                        </div>
                        <div id="resumable-status" class="small text-muted mt-1">Waiting</div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="save-btn" class="btn btn-primary btn-md">Upload</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Review Document-->
<?php foreach ($documents as $d) : ?>
    <div class="modal fade" id="exampleModalReview-<?= esc($d['id']) ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title font-weight-bold">REVIEW DOCUMENT</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php
                    $result = preg_replace('#/[^/]*$#', '/', $d['document_code']);
                    $filename = basename($d['filename']);
                    $path = 'uploads/' . $result . '/' . $filename;

                    // If filename has special characters, encode them for URL
                    ?>
                    <!-- show video -->
                    <?php if (in_array($d['filetype'], ['jpg', 'jpeg', 'png', 'mp4', 'pdf'])): ?>
                        <div class="embed-responsive embed-responsive-16by9">
                            <?php if ($d['filetype'] === 'mp4'): ?>
                                <video class="embed-responsive-item" controls>
                                    <source src="<?= base_url($path) ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            <?php elseif (in_array($d['filetype'], ['jpg', 'jpeg', 'png'])): ?>
                                <img src="<?= base_url($path) ?>" class="img-fluid" alt="<?= esc($filename) ?>">
                            <?php elseif ($d['filetype'] === 'pdf') : ?>
                                <embed src="<?= base_url($path) ?>" type="application/pdf" width="100%" height="100%" />
                            <?php endif; ?>
                        </div>
                    <?php else : ?>
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center">
                                <p class="mb-2">Tipe file tidak didukung untuk preview.</p>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Modal Detail Document-->
<?php foreach ($documents as $d) : ?>
    <div class="modal fade" id="exampleModalDetail-<?= esc($d['id']) ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">DETAIL DOCUMENT</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul class="list-group">
                        <li class="list-group-item"><span class="font-weight-bold">Document Code :</span> <?= esc($d['document_code']) ?></li>
                        <li class="list-group-item "><span class="font-weight-bold">Upload Info :</span> <?= esc($d['upload_by_name']) ?>, <?= date('d M Y', strtotime($d['upload_date'])) ?></span></li>
                        <li class="list-group-item"><span class="font-weight-bold">Location :</span> <span><?= esc($d['hardcopy_name']) ?> - <?= esc($d['position']) ?></span></li>
                        <li class="list-group-item"><span class="font-weight-bold">Category :</span> <span><?= esc($d['category_name']) ?></span></li>
                        <li class="list-group-item"><span class="font-weight-bold">Criteria :</span> <span><?= esc($d['criteria_name']) ?></span></li>
                        <li class="list-group-item"><span class="font-weight-bold">Description :</span> <span><?= esc($d['description']) ?></span></li>
                        <li class="list-group-item"><span class="font-weight-bold">Tags :</span> <span><?= esc($d['tags']) ?></span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    </div>
<?php endforeach; ?>

<!-- Modal Detail Download Document-->
<div class="modal fade" id="exampleModalDetailDownloadDocument" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">DETAIL DOWNLOAD DOCUMENT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>

<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" role="dialog" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cartModalLabel">Download Cart</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                <div id="cartItemsContainer">
                    <p class="text-muted">No documents in cart.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="clearCartBtn" class="btn btn-secondary">Clear</button>
                <button type="button" id="downloadCartBtn" class="btn btn-primary">Download Selected</button>
            </div>
        </div>
    </div>
</div>

<!-- Download Progress Modal -->
<div class="modal fade" id="downloadProgressModal" tabindex="-1" role="dialog" aria-labelledby="downloadProgressLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="downloadProgressLabel">Preparing download</h5>
            </div>
            <div class="modal-body">
                <p id="downloadStatus">Preparing files for download. Please wait...</p>
                <div class="progress">
                    <div id="downloadProgressBar" class="progress-bar" role="progressbar" style="width: 0%">0%</div>
                </div>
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
<script src="<?= base_url('dist/js/dataTables-data.js') ?>"></script>
<!-- Select2 JavaScript -->
<script src="<?= base_url('vendors/select2/dist/js/select2.full.min.js') ?>"></script>
<script src="<?= base_url('dist/js/select2-data.js') ?>"></script>
<!-- Load Criteria -->
<script>
    // Debug: log selected category id when user picks an option
    document.addEventListener('DOMContentLoaded', function() {
        const category = document.getElementById('category');
        const categoryFilter = document.getElementById('category_filter');
        // const categoryFilter = document.getElementById('category_filter');
        // const ruasFilter = document.getElementById('ruas_filter');
        // const criteriaFilter = document.getElementById('criteria_filter');
        // const searchInput = document.getElementById('search_query');

        // When user changes the selection
        category.addEventListener('change', function(e) {
            const id = this.value;
            loadCriteria(id);

        });

        // When user changes the selection in filter
        categoryFilter.addEventListener('change', function(e) {
            const id = this.value;
            loadCriteria(id, 'criteria_filter');
        });

        // Also load criteria when filter changes (for consistency)
        // categoryFilter.addEventListener('change', function(e) {
        //     const id = this.value;
        //     loadCriteria(id, 'criteria_filter');
        //     applyFilters();
        // });

        // When place or criteria selects change -> apply filters
        // ruasFilter.addEventListener('change', applyFilters);
        // document.getElementById('criteria_filter').addEventListener('change', applyFilters);
        // if (searchInput) searchInput.addEventListener('input', applyFilters);

        async function loadCriteria(categoryId, targetSelectId) {
            try {
                const response = await fetch(`/beranda/getCriteria/${categoryId}`);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                const criteria = await response.json();
                const targetId = targetSelectId || 'criteria';
                const criteriaList = document.getElementById(targetId);
                if (!criteriaList) return;
                criteriaList.innerHTML = '<option value="">-- All criteria --</option>'; // Reset options for filters

                criteria.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.criteria_code}. ${item.name}`;
                    criteriaList.appendChild(option);
                });
            } catch (error) {
                console.error('Error fetching criteria:', error);
            }
        }

        // function applyFilters() {
        //     const placeVal = ruasFilter ? ruasFilter.value : '';
        //     const catVal = categoryFilter ? categoryFilter.value : '';
        //     const critVal = criteriaFilter ? criteriaFilter.value : '';
        //     const q = searchInput ? searchInput.value.trim().toLowerCase() : '';

        //     document.querySelectorAll('#datable_1 tbody tr').forEach(row => {
        //         let show = true;
        //         if (placeVal) {
        //             show = show && row.getAttribute('data-place-id') === placeVal;
        //         }
        //         if (catVal) {
        //             show = show && row.getAttribute('data-category-id') === catVal;
        //         }
        //         if (critVal) {
        //             show = show && row.getAttribute('data-criteria-id') === critVal;
        //         }
        //         if (q) {
        //             const subj = (row.getAttribute('data-subject') || '').toLowerCase();
        //             const fname = (row.getAttribute('data-filename') || '').toLowerCase();
        //             show = show && (subj.indexOf(q) !== -1 || fname.indexOf(q) !== -1);
        //         }

        //         row.style.display = show ? '' : 'none';
        //     });
        // }

        let getFiles = document.getElementsByClassName('file');
        for (let i = 0; i < getFiles.length; i++) {
            getFiles[i].addEventListener('change', function() {
                let files = this.files;
                let fileNames = Array.from(files).map(file => file.name).join(', ');

                let maxLength = 40; // Batasi panjang nama file yang ditampilkan
                let displayText = fileNames.length > maxLength ? fileNames.substring(0, maxLength) + '...' : fileNames;

                this.nextElementSibling.innerHTML = displayText;
            });
        }
    });
</script>
<!-- Resumable.js for chunked uploads -->
<script src="https://cdn.jsdelivr.net/npm/resumablejs@1/resumable.min.js"></script>
<script>
    // Resumable.js integration for large MP4 uploads
    document.addEventListener('DOMContentLoaded', function() {
        // Create a Resumable instance for chunked uploads (use for all file types)
        const r = new Resumable({
            target: '/beranda/upload_chunk',
            chunkSize: 8 * 1024 * 1024, // 8MB
            simultaneousUploads: 1,
            testChunks: true,
            // accept common types we allow: videos, images, pdfs, spreadsheets
            // Resumable checks MIME by file.type; we'll not rely solely on it on client side.
            query: function() {
                // include metadata so server can save under correct place/category/criteria
                return {
                    subject: document.getElementById('subject') ? document.getElementById('subject').value : '',
                    document_date: document.getElementById('document_date') ? document.getElementById('document_date').value : '',
                    hardcopy: document.getElementById('hardcopy') ? document.getElementById('hardcopy').value : '',
                    position: document.getElementById('position') ? document.getElementById('position').value : '',
                    description: document.getElementById('description') ? document.getElementById('description').value : '',
                    tags: document.getElementById('input_tags') ? Array.from(document.getElementById('input_tags').selectedOptions).map(option => option.value) : [],
                    place: document.getElementById('place') ? document.getElementById('place').value : '',
                    category: document.getElementById('category') ? document.getElementById('category').value : '',
                    criteria: document.getElementById('criteria') ? document.getElementById('criteria').value : ''
                };
            }
        });

        // Upload state helpers
        let isUploading = false;
        // track multiple-file upload/assemble progress
        let totalQueued = 0;
        let assembledCount = 0;
        let anyFailure = false;

        function setUploading(state) {
            isUploading = !!state;
            const form = document.getElementById('document-form');
            if (form) {
                // disable/enable all form controls inside the modal
                const controls = form.querySelectorAll('input, select, textarea, button');
                controls.forEach(c => {
                    // keep Save button state managed separately
                    if (c.id === 'save-btn') return;
                    try {
                        c.disabled = !!state;
                    } catch (e) {}
                });
            }

            // disable close buttons / dismiss controls in the modal
            const modal = document.getElementById('exampleModalAddDocument');
            if (modal) {
                const closers = modal.querySelectorAll('.close, [data-dismiss="modal"]');
                closers.forEach(b => {
                    try {
                        b.disabled = !!state;
                    } catch (e) {}
                });
            }
        }

        // Prevent modal from closing when uploading (Bootstrap event)
        if (window.jQuery) {
            try {
                const $modal = window.jQuery('#exampleModalAddDocument');
                $modal.on('hide.bs.modal', function(e) {
                    if (isUploading) {
                        e.preventDefault();
                        return false;
                    }
                });
            } catch (e) {
                // ignore if bootstrap not present
            }
        }

        // Warn on page unload while uploading
        window.addEventListener('beforeunload', function(e) {
            if (isUploading) {
                e.preventDefault();
                e.returnValue = 'Upload in progress. Are you sure you want to leave?';
                return e.returnValue;
            }
        });

        // Wire the Bootstrap custom-file input to Resumable
        const visibleInput = document.getElementById('resumable-file-input');
        if (visibleInput) {
            // set accept list to match allowed types
            visibleInput.accept = '.pdf,.xls,.xlsx,.jpg,.jpeg,.png,.mp4';

            visibleInput.addEventListener('change', function(e) {
                const files = Array.from(e.target.files || []);
                if (!files.length) return;

                // update label
                const label = this.nextElementSibling;
                if (label) {
                    const names = files.map(f => f.name).join(', ');
                    label.textContent = names.length > 60 ? names.substring(0, 57) + '...' : names;
                }

                files.forEach(file => r.addFile(file));
            });
        }

        // Add file to Resumable when dropped/selected
        // When files are added, queue them but do NOT start upload yet
        r.on('fileAdded', function(file) {
            console.log('File queued for upload:', file.fileName);
            const ui = document.getElementById('resumable-ui');
            const fname = document.getElementById('resumable-filename');
            const status = document.getElementById('resumable-status');

            if (ui) ui.style.display = 'block';
            // show currently selected filename (for multiple files, show count)
            const pending = r.files.length;
            if (fname) fname.textContent = pending > 1 ? pending + ' files selected' : file.fileName;
            if (status) status.textContent = 'Ready to upload';
        });

        r.on('fileProgress', function(file) {
            const percent = Math.floor(file.progress() * 100);
            // show per-file percent
            console.log('Upload progress:', percent + '% for', file.fileName);
            const progressBar = document.getElementById('resumable-progress-bar');
            const status = document.getElementById('resumable-status');
            if (progressBar) {
                progressBar.style.width = percent + '%';
                progressBar.textContent = percent + '%';
            }
            if (status) status.textContent = 'Uploading — ' + percent + '%';
        });

        r.on('fileSuccess', function(file, response) {
            console.log('Upload finished:', response);
            const status = document.getElementById('resumable-status');
            if (status) status.textContent = 'Upload complete — assembling file on server...';

            // Notify server to assemble the chunks
            fetch('/beranda/upload_complete', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    resumableIdentifier: (file.uniqueIdentifier || file.resumableIdentifier || (file.file && file.file.uniqueIdentifier)),
                    resumableFilename: (file.fileName || (file.file && file.file.name)),
                    subject: document.getElementById('subject') ? document.getElementById('subject').value : '',
                    document_date: document.getElementById('document_date') ? document.getElementById('document_date').value : '',
                    hardcopy: document.getElementById('hardcopy') ? document.getElementById('hardcopy').value : '',
                    position: document.getElementById('position') ? document.getElementById('position').value : '',
                    description: document.getElementById('description') ? document.getElementById('description').value : '',
                    tags: document.getElementById('input_tags') ? Array.from(document.getElementById('input_tags').selectedOptions).map(option => option.value) : [],
                    place: document.getElementById('place') ? document.getElementById('place').value : '',
                    category: document.getElementById('category') ? document.getElementById('category').value : '',
                    criteria: document.getElementById('criteria') ? document.getElementById('criteria').value : ''
                })
            }).then(resp => resp.json()).then(data => {
                const status = document.getElementById('resumable-status');
                const submitBtn = document.querySelector('#exampleModalAddDocument .modal-footer button[type="submit"]');
                if (data.success) {
                    if (status) status.textContent = 'File assembled and upload completed.';
                } else {
                    if (status) status.textContent = 'Assemble failed: ' + (data.message || 'Unknown');
                    anyFailure = true;
                }

                // increment assembled counter and finalize when all processed
                assembledCount++;
                if (submitBtn) submitBtn.disabled = false;

                if (totalQueued > 0 && assembledCount >= totalQueued) {
                    try {
                        setUploading(false);
                    } catch (e) {}
                    if (anyFailure) {
                        alert('Upload finished, but some files failed to assemble.');
                    } else {
                        alert('All uploads completed successfully.');
                    }
                    window.location.reload();
                }
            }).catch(err => {
                console.error('Complete error', err);
                anyFailure = true;
                assembledCount++;
                const submitBtn = document.querySelector('#exampleModalAddDocument .modal-footer button[type="submit"]');
                if (submitBtn) submitBtn.disabled = false;
                if (totalQueued > 0 && assembledCount >= totalQueued) {
                    try {
                        setUploading(false);
                    } catch (e) {}
                    alert('Upload finished, but some files failed to assemble.');
                    window.location.reload();
                }
            });
        });

        r.on('fileError', function(file, message) {
            console.error('Upload error', message);
            alert('Upload error: ' + message);
            const status = document.getElementById('resumable-status');
            if (status) status.textContent = 'Upload error';
            const saveBtn = document.getElementById('save-btn');
            if (saveBtn) saveBtn.disabled = false;
            try {
                setUploading(false);
            } catch (e) {}
        });

        // Save button: validate form then start upload
        const saveBtn = document.getElementById('save-btn');
        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                // Simple client-side validation
                const place = document.getElementById('place').value;
                const category = document.getElementById('category').value;
                const criteria = document.getElementById('criteria').value;
                const subject = document.getElementById('subject').value;

                if (!place || !category || !criteria) {
                    alert('Please select Place, Category, and Criteria before saving.');
                    return;
                }
                if (!subject || subject.trim() === '') {
                    alert('Please enter Subject.');
                    return;
                }

                if (r.files.length === 0) {
                    alert('Please choose at least one file to upload.');
                    return;
                }

                // disable save and start upload
                saveBtn.disabled = true;
                // prepare counters for multiple file assembly
                totalQueued = r.files.length;
                assembledCount = 0;
                anyFailure = false;
                const status = document.getElementById('resumable-status');
                if (status) status.textContent = 'Starting upload...';
                // set uploading state (disable inputs + modal close)
                try {
                    setUploading(true);
                } catch (e) {}
                // start upload of queued files
                r.upload();
            });
        }
    });
</script>
<!-- Clipboard copy for preview link -->
<script>
    // Copy preview link to clipboard when user clicks the copy-preview-btn
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.copy-preview-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const url = this.getAttribute('data-preview');
                if (!url) return;

                // Use Clipboard API if available
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(() => {
                        alert('Preview link copied to clipboard:\n' + url);
                    }).catch(err => {
                        console.error('Clipboard write failed', err);
                        // fallback to prompt
                        window.prompt('Copy the preview link:', url);
                    });
                } else {
                    // Fallback for older browsers: show prompt with the link selected
                    window.prompt('Copy the preview link:', url);
                }
            });
        });
    });
</script>
<!-- Cart management using sessionStorage -->
<script>
    // Cart management using sessionStorage
    (function() {
        const CART_KEY = 'document_cart';

        function getCart() {
            try {
                return JSON.parse(sessionStorage.getItem(CART_KEY) || '[]');
            } catch (e) {
                return [];
            }
        }

        function saveCart(c) {
            sessionStorage.setItem(CART_KEY, JSON.stringify(c));
        }

        function addToCart(item) {
            const cart = getCart();
            if (!cart.find(i => i.id === item.id)) {
                cart.push(item);
                saveCart(cart);
                renderCartCount();
                setAddToCartButtonState(item.id, true);
            }
        }

        function removeFromCart(id) {
            let cart = getCart();
            cart = cart.filter(i => i.id !== id);
            saveCart(cart);
            renderCartCount();
            setAddToCartButtonState(id, false);
        }

        function clearCart() {
            saveCart([]);
            renderCartCount();
            // reset all add-to-cart buttons
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-secondary');
            });
        }

        function renderCartCount() {
            const c = getCart();
            const badge = document.getElementById('cartCount');
            if (badge) badge.textContent = c.length;
        }

        function renderCartItems() {
            const container = document.getElementById('cartItemsContainer');
            const cart = getCart();
            if (!container) return;
            if (!cart.length) {
                container.innerHTML = '<p class="text-muted">No documents in cart.</p>';
                return;
            }
            let html = '<ul class="list-group">';
            cart.forEach(item => {
                html += `<li class="list-group-item d-flex justify-content-between align-items-center">${escapeHtml(item.filename)} <button class="btn btn-sm btn-danger remove-cart-item" data-id="${item.id}">Remove</button></li>`;
            });
            html += '</ul>';
            container.innerHTML = html;
        }

        function setAddToCartButtonState(id, added) {
            if (!id) return;
            const selector = '.add-to-cart-btn[data-id="' + id + '"]';
            document.querySelectorAll(selector).forEach(btn => {
                if (added) {
                    btn.classList.remove('btn-secondary');
                    btn.classList.add('btn-success');
                    btn.setAttribute('title', 'Added to cart');
                } else {
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-secondary');
                    btn.setAttribute('title', 'Add to cart');
                }
            });
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>\"']/g, function(m) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": "&#39;"
                } [m];
            });
        }

        // wire add-to-cart buttons
        document.addEventListener('DOMContentLoaded', function() {
            renderCartCount();

            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const id = this.getAttribute('data-id');
                    const filename = this.getAttribute('data-filename');
                    if (!id) return;

                    // Toggle: if present -> remove, otherwise add
                    const cart = getCart();
                    const exists = cart.find(i => i.id === id);
                    if (exists) {
                        removeFromCart(id);
                        setAddToCartButtonState(id, false);
                    } else {
                        addToCart({
                            id: id,
                            filename: filename
                        });
                        setAddToCartButtonState(id, true);
                    }

                    // ensure cart UI is updated
                    renderCartCount();
                });
            });

            // Initialize add-to-cart buttons from current cart state
            const existingCart = getCart();
            if (existingCart && existingCart.length) {
                existingCart.forEach(item => setAddToCartButtonState(item.id, true));
            }

            // open cart modal -> render items
            const openCartBtn = document.getElementById('openCartBtn');
            if (openCartBtn) {
                openCartBtn.addEventListener('click', function() {
                    renderCartItems();
                });
            }

            // clear cart
            const clearBtn = document.getElementById('clearCartBtn');
            if (clearBtn) clearBtn.addEventListener('click', function() {
                clearCart();
                renderCartItems();
            });

            // remove single item
            document.body.addEventListener('click', function(e) {
                if (e.target && e.target.matches('.remove-cart-item')) {
                    const id = e.target.getAttribute('data-id');
                    removeFromCart(id);
                    renderCartItems();
                }
            });

            // download selected -> POST to server to create a zip or stream multiple files
            const downloadBtn = document.getElementById('downloadCartBtn');
            if (downloadBtn) {
                downloadBtn.addEventListener('click', async function() {
                    const cart = getCart();
                    if (!cart.length) {
                        alert('Cart is empty');
                        return;
                    }

                    // Disable UI interactions while preparing/download
                    document.querySelectorAll('button, a').forEach(el => el.disabled = true);
                    // show progress modal
                    const progressModal = window.jQuery('#downloadProgressModal');
                    progressModal.modal('show');
                    const statusEl = document.getElementById('downloadStatus');
                    const progressBar = document.getElementById('downloadProgressBar');

                    try {
                        const resp = await fetch('<?= base_url('beranda/document/batchDownload') ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                ids: cart.map(i => i.id)
                            })
                        });

                        if (!resp.ok) throw new Error('Server error');

                        // Read stream with progress if content-length provided
                        const contentLength = resp.headers.get('Content-Length');
                        if (!resp.body) {
                            // fallback: blob
                            const blob = await resp.blob();
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = 'documents.zip';
                            document.body.appendChild(a);
                            a.click();
                            a.remove();
                            window.URL.revokeObjectURL(url);
                        } else {
                            const reader = resp.body.getReader();
                            const total = contentLength ? parseInt(contentLength, 10) : null;
                            let received = 0;
                            const chunks = [];
                            while (true) {
                                const {
                                    done,
                                    value
                                } = await reader.read();
                                if (done) break;
                                chunks.push(value);
                                received += value.length;
                                if (total && progressBar) {
                                    const pct = Math.round((received / total) * 100);
                                    progressBar.style.width = pct + '%';
                                    progressBar.textContent = pct + '%';
                                    if (statusEl) statusEl.textContent = 'Downloading... ' + pct + '%';
                                } else if (progressBar) {
                                    // indeterminate progress
                                    progressBar.style.width = '50%';
                                    progressBar.textContent = 'Downloading...';
                                }
                            }

                            // combine chunks into blob and trigger download
                            const blob = new Blob(chunks);
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = 'documents.zip';
                            document.body.appendChild(a);
                            a.click();
                            a.remove();
                            window.URL.revokeObjectURL(url);
                        }

                        // optional: clear cart
                        clearCart();
                        renderCartItems();
                    } catch (err) {

                        console.error('Batch download failed', err);
                        alert('Batch download failed. ' + (err.message || ''));
                    } finally {
                        // hide modal and re-enable UI
                        if (progressModal) progressModal.modal('hide');
                        document.querySelectorAll('button, a').forEach(el => el.disabled = false);
                        // reset progress bar
                        if (progressBar) {
                            progressBar.style.width = '0%';
                            progressBar.textContent = '0%';
                        }
                        if (statusEl) statusEl.textContent = 'Preparing files for download. Please wait...';
                    }
                });
            }
        });
    })();

    document.addEventListener('DOMContentLoaded', function() {
        const addAllBtn = document.getElementById('addAllToCartBtn');
        if (!addAllBtn) return;

        addAllBtn.addEventListener('click', function() {
            const buttons = document.querySelectorAll('.add-to-cart-btn');
            if (!buttons.length) {
                alert('Tidak ada dokumen di halaman.');
                return;
            }

            let addedCount = 0;
            buttons.forEach(btn => {
                // Hanya klik tombol yang belum ditambahkan
                if (!btn.classList.contains('btn-success')) {
                    btn.click();
                    addedCount++;
                }
            });

            if (addedCount === 0) {
                alert('Semua dokumen sudah ada di cart.');
            } else {
                alert(`${addedCount} dokumen berhasil ditambahkan ke cart.`);
            }
        });
    });
</script>
<?= $this->endSection(); ?>