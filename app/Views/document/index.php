<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<!-- Data Table CSS -->
<link href="<?= base_url('vendors/datatables.net-dt/css/jquery.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('vendors/datatables.net-responsive-dt/css/responsive.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<!-- select2 CSS -->
<link href="<?= base_url('vendors/select2/dist/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
<!-- Toastr CSS -->
<link href="<?= base_url('vendors/jquery-toast-plugin/dist/jquery.toast.min.css') ?>" rel="stylesheet" type="text/css" />
<!-- Jsuites CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.css" type="text/css" />

<!-- Jspreadsheet CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4/dist/jspreadsheet.min.css" type="text/css" />



<!-- custom CSS -->
<style>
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
    <div class="table-wrap">
        <div class="d-flex flex-wrap justify-content-between align-items-end " style="gap: 20px;">
            <div class="d-flex flex-wrap" style="gap: 15px;">
                <div class="form-group" style="width: 250px;">
                    <select id="ruasSelect" class="form-control">
                        <option value="">Semua Ruas</option>
                        <?php foreach ($ruas as $r): ?>
                            <option value="<?= esc($r['id']) ?>"><?= esc($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="width: 250px;">
                    <select id="categorySelect" class="form-control">
                        <option value="">Semua Category</option>
                    </select>
                </div>

                <div class="form-group" style="width: 250px;">
                    <select id="criteriaSelect" class="form-control">
                        <option value="">Semua Criteria</option>x
                    </select>
                </div>

                <div class="form-group" style="width: 250px;">
                    <select name="tags_filter[]" id="input_tags_filter" class="form-control" multiple="multiple" data-toggle="tooltip" data-placement="top" title="Filter berdasarkan 'Tags'">
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <button type="button" id="addAllToCartBtn"
                    class="btn btn-sm btn-primary"
                    data-toggle="tooltip" data-placement="top" title="Button Add All Documents to Cart">
                    <i data-feather="plus-square"></i>
                </button>
                <div class="d-inline-block">
                    <button type="button" id="openCartBtn"
                        class="btn btn-sm btn-primary position-relative ml-5"
                        data-toggle="modal"
                        data-target="#cartModal"
                        data-toggle="tooltip" data-placement="top" title="Button Download Cart">
                        <i data-feather="download-cloud"></i>
                        <span id="cartCount"
                            class="badge badge-light position-absolute"
                            style="top: -8px; right: -6px; font-size: 0.75rem; padding: 0.3em 0.45em;">
                            0
                        </span>
                    </button>
                </div>
                <button type="button" class="btn btn-sm btn-primary ml-5" data-toggle="modal" data-target="#exampleModalAddDocument" data-toggle="tooltip" data-placement="top" title="Button Upload Document">
                    <i data-feather="upload-cloud"></i>
                </button>
            </div>

        </div>
        <table id="datable_5" class="table table-hover pb-30 text-center">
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
        </table>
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
                            <input type="file" id="resumable-file-input" class="custom-file-input" multiple accept="image/*,video/mp4,application/pdf,.xls,.xlsx">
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

<!-- Modal Preview Document-->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="previewBody">
                <p>Loading preview...</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Document-->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="detailBody">
                <p>Loading detail...</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Document-->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="editBody">
            </div>
        </div>
    </div>
</div>

<!-- Modal Cart Document-->
<div class="modal fade" id="cartModal" tabindex="-1" role="dialog" aria-labelledby="cartLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cartModalLabel">Downloads Cart</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                <div id="cartItemsContainer">
                    <p class="text-muted">No documents in cart.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="downloadCartBtn" class="btn btn-primary">Download ZIP</button>
                <button type="button" id="exportExcelBtn" class="btn btn-success">Export Excel</button>
                <button type="button" id="clearCartBtn" class="btn btn-secondary">Clear</button>
            </div>
        </div>
    </div>
</div>

<!-- Download Progress Modal -->
<div class="modal fade" id="downloadProgressModal" tabindex="-1" role="dialog" aria-labelledby="downloadProgressLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <p id="downloadStatus">Preparing files for download. Please wait...</p>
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

<!-- Toastr JS -->
<script src="<?= base_url() ?>vendors/jquery-toast-plugin/dist/jquery.toast.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Jsuites JS -->
<script src="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.js"></script>


<!-- Jspreadsheet JS -->
<script src="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4/dist/index.min.js"></script>


<!-- SheetJS -->
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>


<!-- Load Category -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ruasSelect = document.getElementById('ruasSelect');
        const ruasInput = document.getElementById('place');

        if (ruasSelect) {
            ruasSelect.addEventListener('change', function() {
                const id = this.value;
                loadCategory(id, 'categorySelect')
            })
        }

        if (ruasInput) {
            ruasInput.addEventListener('change', function() {
                const id = this.value;
                loadCategory(id, 'category')
            })
        }

        async function loadCategory(ruasId, targetId) {
            const categoryList = document.getElementById(targetId)

            if (!categoryList) return;

            // Reset awal berdasarkan target
            // categoryList.innerHTML =
            //     targetId === 'categorySelect' ?
            //     '<option value="">Semua Category</option>' :
            //     '<option value="" disabled selected>-- Select Category --</option>';

            const baseUrl = "<?= base_url() ?>";
            const url = ruasId ?
                `${baseUrl}/beranda/getCategory/${ruasId}` :
                `${baseUrl}/beranda/getCategory`;

            try {
                const response = await fetch(url)
                if (!response.ok) throw new Error('Network response was not ok');

                const categories = await response.json()
                renderCategories(categories, targetId);
            } catch (error) {
                console.error('Error fetching criteria:', error);
            }

        }

        // Render hasil category ke dropdown target
        function renderCategories(categories, targetId) {
            const categoryList = document.getElementById(targetId);
            if (!categoryList || !Array.isArray(categories)) return;

            categoryList.innerHTML =
                targetId === 'categorySelect' ?
                '<option value="">Semua Category</option>' :
                '<option value="" disabled selected>-- Select Category --</option>';

            categories.forEach(parent => {
                if (parent.children && parent.children.length > 0) {
                    // Buat optgroup
                    const optGroup = document.createElement('optgroup');
                    optGroup.label = `${parent.category_code}. ${parent.name}`;

                    parent.children.forEach(child => {
                        const option = document.createElement('option');
                        option.value = child.id;
                        option.textContent = `${child.category_code}. ${child.name}`;
                        optGroup.appendChild(option);
                    });

                    categoryList.appendChild(optGroup);
                } else {
                    // Buat single option
                    const option = document.createElement('option');
                    option.value = parent.id;
                    option.textContent = `${parent.category_code}. ${parent.name}`;
                    categoryList.appendChild(option);
                }
            });
        }

        loadCategory('', 'categorySelect');
    })
</script>

<!-- Load Criteria -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('categorySelect');
        const categoryInput = document.getElementById('category');

        // Tambahkan event listener hanya jika elemen ada
        if (categorySelect) {
            categorySelect.addEventListener('change', function() {
                const id = this.value;
                loadCriteria(id, 'criteriaSelect');
            });
        }

        if (categoryInput) {
            categoryInput.addEventListener('change', function() {
                const id = this.value;
                loadCriteria(id, 'criteria');
            });
        }

        // 🔥 Fungsi utama untuk load criteria
        async function loadCriteria(categoryId, targetId) {
            const criteriaList = document.getElementById(targetId);
            if (!criteriaList) return;

            // Reset awal berdasarkan target
            criteriaList.innerHTML =
                targetId === 'criteriaSelect' ?
                '<option value="">Semua Criteria</option>' :
                '<option value="" disabled selected>-- Select Criteria --</option>';

            // Jika category kosong, berhenti di sini
            if (!categoryId) return;

            const baseUrl = "<?= base_url() ?>";

            try {
                const response = await fetch(`${baseUrl}/beranda/getCriteria/${categoryId}`);
                if (!response.ok) throw new Error('Network response was not ok');

                const criteria = await response.json();

                if (!Array.isArray(criteria)) return;

                // Tambahkan opsi berdasarkan hasil fetch
                criteria.forEach((item) => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.criteria_code}. ${item.name}`;
                    criteriaList.appendChild(option);
                });
            } catch (error) {
                console.error('Error fetching criteria:', error);
            }
        }
    });
</script>

<!-- Load Tags -->
<script>
    document.addEventListener('DOMContentLoaded', async function() {

        const tagsSelect = document.getElementById('input_tags_filter');

        try {
            const response = await fetch('/beranda/getTags');
            const tags = await response.json();

            let html = '';

            // Loop object
            Object.entries(tags).forEach(([tagName, count]) => {
                html += `<option value="${tagName}">
                        ${tagName}
                     </option>`;
            });

            tagsSelect.innerHTML = html;

        } catch (error) {
            console.error(error);
        }

    });
</script>

<!-- Resumable.js for chunked uploads -->
<script src="https://cdn.jsdelivr.net/npm/resumablejs@1/resumable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const r = new Resumable({
            target: '/beranda/upload_chunk',
            chunkSize: 8 * 1024 * 1024, // 8MB
            simultaneousUploads: 1,
            testChunks: true,
            query: function() {
                return {
                    subject: document.getElementById('subject')?.value || '',
                    document_date: document.getElementById('document_date')?.value || '',
                    hardcopy: document.getElementById('hardcopy')?.value || '',
                    position: document.getElementById('position')?.value || '',
                    description: document.getElementById('description')?.value || '',
                    tags: Array.from(document.getElementById('input_tags')?.selectedOptions || []).map(opt => opt.value),
                    place: document.getElementById('place')?.value || '',
                    category: document.getElementById('category')?.value || '',
                    criteria: document.getElementById('criteria')?.value || ''
                };
            }
        });

        let isUploading = false;
        let totalQueued = 0;
        let assembledCount = 0;
        let currentFileIndex = 0;
        let anyFailure = false;

        function setUploading(state) {
            isUploading = !!state;
            const form = document.getElementById('document-form');
            if (form) {
                const controls = form.querySelectorAll('input, select, textarea, button');
                controls.forEach(c => {
                    if (c.id === 'save-btn') return;
                    try {
                        c.disabled = !!state;
                    } catch (e) {}
                });
            }
        }

        const $modal = window.jQuery ? window.jQuery('#exampleModalAddDocument') : null;
        if ($modal) {
            $modal.on('hide.bs.modal', function(e) {
                if (isUploading) {
                    e.preventDefault();
                    return false;
                }
            });
        }

        window.addEventListener('beforeunload', function(e) {
            if (isUploading) {
                e.preventDefault();
                e.returnValue = 'Upload in progress. Are you sure you want to leave?';
                return e.returnValue;
            }
        });

        const visibleInput = document.getElementById('resumable-file-input');
        if (visibleInput) {
            visibleInput.accept = '.pdf,.xls,.xlsx,.jpg,.jpeg,.png,.mp4';
            visibleInput.addEventListener('change', function(e) {
                const files = Array.from(e.target.files || []);
                if (!files.length) return;

                const label = this.nextElementSibling;
                if (label) {
                    const names = files.map(f => f.name).join(', ');
                    label.textContent = names.length > 60 ? names.substring(0, 50) + '...' : names;
                }

                files.forEach(file => r.addFile(file));
            });
        }

        // Saat file ditambahkan
        r.on('fileAdded', function(file) {
            const ui = document.getElementById('resumable-ui');
            const fname = document.getElementById('resumable-filename');
            const status = document.getElementById('resumable-status');

            if (ui) ui.style.display = 'block';
            const pending = r.files.length;
            totalQueued = pending;
            if (fname) fname.textContent = pending > 1 ? pending + ' files selected' : file.fileName;
            if (status) status.textContent = 'Ready to upload';
        });

        // Saat upload dimulai
        r.on('uploadStart', function() {
            currentFileIndex = 1;
            const status = document.getElementById('resumable-status');
            if (status) status.textContent = `1 of ${totalQueued} uploading...`;
        });

        // Saat ada progress
        r.on('fileProgress', function(file) {
            const percent = Math.floor(file.progress() * 100);
            const progressBar = document.getElementById('resumable-progress-bar');
            const status = document.getElementById('resumable-status');
            if (progressBar) {
                progressBar.style.width = percent + '%';
                progressBar.textContent = percent + '%';
            }
            if (status) status.textContent = `${currentFileIndex} of ${totalQueued} uploading... (${percent}%)`;
        });

        // Saat satu file selesai upload
        r.on('fileSuccess', function(file, response) {
            const status = document.getElementById('resumable-status');
            if (status) status.textContent = `Upload complete — assembling file ${currentFileIndex} of ${totalQueued}...`;

            fetch('/beranda/upload_complete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        resumableIdentifier: file.uniqueIdentifier,
                        resumableFilename: file.fileName,
                        subject: document.getElementById('subject')?.value || '',
                        document_date: document.getElementById('document_date')?.value || '',
                        hardcopy: document.getElementById('hardcopy')?.value || '',
                        position: document.getElementById('position')?.value || '',
                        description: document.getElementById('description')?.value || '',
                        tags: Array.from(document.getElementById('input_tags')?.selectedOptions || []).map(opt => opt.value),
                        place: document.getElementById('place')?.value || '',
                        category: document.getElementById('category')?.value || '',
                        criteria: document.getElementById('criteria')?.value || ''
                    })
                })
                .then(resp => resp.json())
                .then(data => {
                    const status = document.getElementById('resumable-status');
                    if (data.success) {
                        if (status) status.textContent = `File ${currentFileIndex} assembled successfully.`;
                    } else {
                        if (status) status.textContent = `Assemble failed for file ${currentFileIndex}: ${data.message || 'Unknown error'}`;
                        anyFailure = true;
                    }

                    assembledCount++;

                    // Jika masih ada file tersisa
                    if (assembledCount < totalQueued) {
                        currentFileIndex++;
                        if (status) status.textContent = `${currentFileIndex} of ${totalQueued} uploading...`;
                    } else {
                        // Semua selesai
                        setUploading(false);
                        if (anyFailure) {
                            Swal.fire({
                                title: "Upload Finished",
                                text: "Upload finished, but some files failed to assemble.",
                                showConfirmButton: false,
                                icon: "warning"
                            });
                        } else {
                            Swal.fire({
                                title: "Success",
                                text: "All files have been uploaded successfully.",
                                showConfirmButton: false,
                                icon: "success"
                            });
                        }
                        window.location.reload();
                    }
                })
                .catch(err => {
                    console.error('Complete error', err);
                    anyFailure = true;
                    assembledCount++;
                    if (assembledCount >= totalQueued) {
                        setUploading(false);
                        Swal.fire({
                            title: "Upload Finished",
                            text: "Upload finished, but some files failed to assemble.",
                            showConfirmButton: false,
                            icon: "warning"
                        });
                        window.location.reload();
                    }
                });
        });

        // Saat error upload
        r.on('fileError', function(file, message) {
            console.error('Upload error', message);
            Swal.fire({
                title: "Upload Error",
                text: `Upload error on file ${currentFileIndex}: ${message}`,
                icon: "error"
            });
            const status = document.getElementById('resumable-status');
            if (status) status.textContent = `Upload error on file ${currentFileIndex}`;
            const saveBtn = document.getElementById('save-btn');
            if (saveBtn) saveBtn.disabled = false;
            setUploading(false);
        });

        // 🔽 Klik tombol Upload
        const saveBtn = document.getElementById('save-btn');
        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                // 🔍 Validasi semua input wajib diisi
                const requiredFields = [{
                        id: 'subject',
                        name: 'Subject'
                    },
                    {
                        id: 'document_date',
                        name: 'Document Date'
                    },
                    {
                        id: 'place',
                        name: 'Place'
                    },
                    {
                        id: 'category',
                        name: 'Category'
                    },
                    {
                        id: 'criteria',
                        name: 'Criteria'
                    },
                    {
                        id: 'hardcopy',
                        name: 'Hardcopy'
                    },
                    {
                        id: 'position',
                        name: 'Position'
                    },
                    {
                        id: 'description',
                        name: 'Description'
                    },
                ];

                for (const field of requiredFields) {
                    const el = document.getElementById(field.id);
                    if (!el || !el.value.trim()) {
                        Swal.fire({
                            title: "Validation Error",
                            text: field.name + ' is required.',
                            icon: "warning"
                        });
                        el.focus();
                        return;
                    }
                }

                // 🔍 Validasi tags
                const tags = Array.from(document.getElementById('input_tags').selectedOptions || []).map(opt => opt.value);
                if (tags.length === 0) {
                    Swal.fire({
                        title: "Validation Error",
                        text: 'Please select at least one tag.',
                        icon: "warning"
                    });
                    return;
                }

                // 🔍 Validasi file upload
                if (r.files.length === 0) {
                    Swal.fire({
                        title: "Validation Error",
                        text: 'Please select at least one file to upload.',
                        icon: "warning"
                    });
                    return;
                }

                saveBtn.disabled = true;

                const filenames = r.files.map(f => f.fileName);
                // 🔍 Cek semua filename sebelum upload
                fetch('/beranda/check_duplicate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            filenames
                        })
                    })
                    .then(res => res.json())
                    .then(result => {
                        if (!result.success) {
                            Swal.fire({
                                title: "Error",
                                text: 'Failed to check for duplicate files.',
                                icon: "error"
                            });
                            saveBtn.disabled = false;
                            return;
                        }

                        const duplicates = result.duplicates || [];
                        if (duplicates.length > 0) {
                            Swal.fire({
                                title: "Duplicate Files",
                                text: "Some files are duplicates and will not be uploaded:\n\n" + duplicates.join('\n'),
                                icon: "warning"
                            });
                            // Hapus file duplikat dari antrian Resumable
                            r.files = r.files.filter(f => !duplicates.includes(f.fileName));
                        }

                        if (r.files.length === 0) {
                            Swal.fire({
                                title: "No Files to Upload",
                                text: "All selected files are duplicates. Please choose different files.",
                                icon: "info"
                            });
                            saveBtn.disabled = false;
                            return;
                        }

                        // Mulai upload file yang valid
                        totalQueued = r.files.length;
                        assembledCount = 0;
                        anyFailure = false;
                        const status = document.getElementById('resumable-status');
                        if (status) status.textContent = 'Starting upload...';
                        setUploading(true);
                        r.upload();
                    })
                    .catch(err => {
                        console.error('Error checking duplicates:', err);
                        Swal.fire({
                            title: "Error",
                            text: 'Failed to check for duplicate files.',
                            icon: "error"
                        });
                        saveBtn.disabled = false;
                    });
            });
        }
    });
</script>

<!-- Clipboard copy for preview link -->
<script>
    // Copy preview link to clipboard when user clicks the copy-preview-btn
    $(document).on('click', '.copy-preview-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const url = $(this).data('preview');
        if (!url) return;

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url)
                .then(() =>
                    Swal.fire({
                        title: "Preview link copied to clipboard",
                        text: url,
                        icon: "info"
                    })
                )
                .catch(err => {
                    console.error('Clipboard write failed', err);
                    window.prompt('Copy the preview link:', url);
                });
        } else {
            window.prompt('Copy the preview link:', url);
        }
    });
</script>

<!-- Preview Modal -->
<script>
    $(document).on('click', '.btn-preview', function() {
        const id = $(this).data('id');
        const modal = $('#previewModal');
        const body = $('#previewBody');

        body.html('<p>Loading preview...</p>');
        modal.modal('show');

        $.get('/beranda/document/preview/' + id, function(response) {
            body.html(response);

            // setelah isi modal masuk, jalankan render excel
            setTimeout(() => {
                const container = document.getElementById("excelContainer");
                if (container) renderExcel(container.dataset.url);
            }, 150);

        }).fail(function() {
            body.html('<p class="text-danger">Gagal memuat preview.</p>');
        });
    });
</script>

<!-- Stop Video -->
<script>
    $(document).ready(function() {

        // Event saat modal preview ditutup
        $('#previewModal').on('hidden.bs.modal', function() {
            // Cari semua video di dalam modal
            const videos = $(this).find('video');

            videos.each(function() {
                this.pause(); // hentikan video
                this.currentTime = 0; // reset ke awal
            });

            // Opsional: bersihkan konten preview jika kamu ingin reload setiap kali
            // $('#previewBody').html('<p>Loading preview...</p>');
        });

    });
</script>

<!-- Detail Modal -->
<script>
    $(document).on('click', '.btn-detail', function() {
        const id = $(this).data('id');
        const modal = $('#detailModal');
        const body = $('#detailBody');

        console.log('Loading detail for document ID:', id);

        body.html('<p>Loading detail...</p>');
        modal.modal('show');

        $.get('/beranda/document/detail/' + id, function(response) {
            body.html(response);
        }).fail(function(xhr) {
            console.error("Error:", xhr.status, xhr.responseText);
            body.html('<p class="text-danger">Gagal memuat detail (' + xhr.status + ')</p>');
        });
    });
</script>

<!-- Edit Modal -->
<script>
    $(document).on('click', '.btn-edit', function() {
        const id = $(this).data('id');
        const modal = $('#editModal');
        const body = $('#editBody');

        body.html('<p>Loading detail...</p>');
        modal.modal('show');

        $.get('/beranda/document/edit/' + id, function(response) {
            body.html(response);
        }).fail(function(xhr) {
            console.error("Error:", xhr.status, xhr.responseText);
            body.html('<p class="text-danger">Gagal memuat detail (' + xhr.status + ')</p>');
        });
    });
</script>

<!-- Delete Document -->
<script>
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();

        const id = $(this).data('id');

        // Konfirmasi hapus
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-3',
                confirmButton: 'px-3 py-2',
                cancelButton: 'px-3 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // ✅ Hanya eksekusi AJAX jika dikonfirmasi
                $.ajax({
                    url: '/beranda/document/delete/' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            icon: response.success ? 'success' : 'error',
                            title: response.success ? 'Berhasil!' : 'Gagal!',
                            text: response.message || (response.success ?
                                'Dokumen berhasil dihapus.' :
                                'Terjadi kesalahan saat menghapus dokumen.'),
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // 🔄 Reload DataTables tanpa refresh halaman
                        if ($.fn.DataTable.isDataTable('#datable_5')) {
                            $('#datable_5').DataTable().ajax.reload(null, false);
                        }
                    },
                    error: function(xhr) {
                        console.error('Delete failed:', xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan!',
                            text: 'Terjadi kesalahan saat menghapus dokumen.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });
    });
</script>

<!-- Cart Management -->
<script>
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

        function renderCartCount() {
            const count = getCart().length;
            const badge = document.getElementById('cartCount');
            if (badge) badge.textContent = count;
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
                html += `
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    ${escapeHtml(item.filename)}
                    <button class="btn btn-sm btn-danger remove-cart-item" data-id="${item.id}"><i data-feather="trash" style="width: 15px;"></i></button>
                </li>`;
            });
            html += '</ul>';
            container.innerHTML = html;
            feather.replace();
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>\"']/g, m => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [m]));
        }

        function addToCart(item) {
            const cart = getCart();
            if (!cart.find(i => i.id === item.id)) {
                cart.push(item);
                saveCart(cart);
            }
            renderCartCount();
            setAddToCartButtonState(item.id, true);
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
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
            });
            renderCartItems();
        }

        function setAddToCartButtonState(id, added) {
            const btns = document.querySelectorAll(`.add-to-cart-btn[data-id="${id}"]`);
            btns.forEach(btn => {
                if (added) {
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                    btn.setAttribute('title', 'Added to cart');
                } else {
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-primary');
                    btn.setAttribute('title', 'Add to cart');
                }
            });
        }

        // ✅ gunakan delegated event agar tetap berfungsi setelah tabel reload
        $(document).on('click', '.add-to-cart-btn', function() {
            const id = $(this).data('id');
            const filename = $(this).data('filename');
            if (!id) return;

            const cart = getCart();
            const exists = cart.find(i => i.id === id);

            if (exists) {
                removeFromCart(id);
            } else {
                addToCart({
                    id,
                    filename
                });
            }

            renderCartItems(); // update tampilan modal
        });

        // ✅ remove item dari modal cart
        $(document).on('click', '.remove-cart-item', function() {
            const id = $(this).data('id');
            removeFromCart(id);
            renderCartItems();
        });

        // ✅ buka modal cart → tampilkan item
        $('#openCartBtn').on('click', function() {
            renderCartItems();
        });

        // ✅ tombol clear
        $('#clearCartBtn').on('click', function() {
            clearCart();
        });

        $(document).on('draw.dt', function() {
            const table = $('#datable_5').DataTable();
            const currentPageRows = table.rows({
                page: 'current'
            }).nodes();
            const cart = getCart();

            // hanya ubah tombol di halaman aktif
            $(currentPageRows).find('.add-to-cart-btn').each(function() {
                const id = $(this).data('id');
                const inCart = cart.some(item => item.id === id);
                setAddToCartButtonState(id, inCart);
            });

            renderCartCount();
        });


        // ✅ tombol "Add All"
        $('#addAllToCartBtn').on('click', function() {
            const table = $('#datable_5').DataTable(); // ambil instance DataTables
            const rows = table.rows({
                page: 'current'
            }).nodes(); // hanya ambil baris yang tampil saat ini
            const buttons = $(rows).find('.add-to-cart-btn'); // tombol di halaman aktif saja

            if (!buttons.length) {
                $.toast({
                    heading: 'Informasi',
                    text: '<i class="jq-toast-icon" data-feather="download-cloud"></i><p>Tidak ada dokumen di halaman ini.</p>',
                    icon: 'info',
                    position: 'top-right',
                    bgColor: '#007bff',
                    hideAfter: 3000,
                    afterShown: function() {
                        // Panggil feather.replace() agar ikon tampil
                        feather.replace();
                    }
                });
                return;
            }

            let addedCount = 0;
            buttons.each(function() {
                const id = $(this).data('id');
                const filename = $(this).data('filename');

                if (!$(this).hasClass('btn-success')) {
                    addToCart({
                        id,
                        filename
                    });
                    addedCount++;
                }
            });

            if (addedCount === 0) {
                $.toast({
                    heading: 'Peringatan',
                    text: '<i class="jq-toast-icon" data-feather="alert-triangle"></i><p>Semua dokumen di halaman ini sudah ada di cart.</p>',
                    icon: 'warning',
                    bgColor: '#ffc107',
                    position: 'top-right',
                    hideAfter: 3000,
                    afterShown: function() {
                        // Panggil feather.replace() agar ikon tampil
                        feather.replace();
                    }
                });
            } else {
                $.toast({
                    heading: 'Sukses',
                    text: `<i class="jq-toast-icon" data-feather="check-circle"></i><p>${addedCount} dokumen berhasil ditambahkan ke cart.</p>`,
                    icon: 'success',
                    bgColor: '#28a745',
                    position: 'top-right',
                    hideAfter: 3000,
                    afterShown: function() {
                        // Panggil feather.replace() agar ikon tampil
                        feather.replace();
                    }
                });
            }
        });

        // ======== 🔹 Download Handler ========
        $('#downloadCartBtn').on('click', async function() {
            const cart = getCart();
            if (!cart.length) {
                Swal.fire({
                    title: 'Cart is empty',
                    text: 'Please add documents to the cart before downloading.',
                    icon: 'info',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'rounded-3',
                        confirmButton: 'px-3 py-2'
                    }
                });
                return;
            }

            const progressModal = $('#downloadProgressModal');
            const statusEl = document.getElementById('downloadStatus');

            progressModal.modal('show');
            statusEl.textContent = 'Preparing files for download. Please wait...';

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

                const blob = await resp.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                const today = new Date();
                const formattedDate = today.toLocaleDateString('id-ID').replace(/\//g, '-');
                a.href = url;
                a.download = `document_${formattedDate}.zip`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);

                // clear cart & UI
                clearCart();
                renderCartItems();

                statusEl.textContent = 'Download complete!';
                setTimeout(() => progressModal.modal('hide'), 1200);
                $('#cartModal').modal('hide');

            } catch (err) {
                console.error('Batch download failed', err);
                alert('Batch download failed. ' + (err.message || ''));
                Swal.fire({
                    title: 'Download Failed',
                    text: 'An error occurred while preparing your download. Please try again later.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'rounded-3',
                        confirmButton: 'px-3 py-2'
                    }
                });
                progressModal.modal('hide');
            } finally {
                statusEl.textContent = 'Starting download...';
            }
        });

        // ======== 🔹 Export Excel Handler ========
        $('#exportExcelBtn').on('click', async function() {
            const cart = getCart();
            if (!cart.length) {
                Swal.fire({
                    title: 'Cart is empty',
                    text: 'Please add documents to the cart before downloading.',
                    icon: 'info',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'rounded-3',
                        confirmButton: 'px-3 py-2'
                    }
                });
                return;
            }

            const btn = $(this);
            btn.prop('disabled', true).text('Exporting...');
            $('#downloadCartBtn').prop('disabled', true);
            $('#clearCartBtn').prop('disabled', true);

            try {
                const resp = await fetch('<?= base_url('beranda/document/exportExcel') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        ids: cart.map(i => i.id)
                    })
                });

                if (!resp.ok) throw new Error('Server error');

                const blob = await resp.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                const today = new Date();
                const formattedDate = today.toLocaleDateString('id-ID').replace(/\//g, '-');
                a.href = url;
                a.download = `excel_${formattedDate}.xlsx`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);

                // ✅ Tambahan: Bersihkan cart dan UI
                clearCart(); // hapus isi cart dari sessionStorage
                renderCartItems(); // refresh isi modal (jadi kosong)
                $('#cartModal').modal('hide'); // tutup modal cart

                Swal.fire({
                    title: 'Success',
                    text: 'Excel export completed successfully.',
                    icon: 'success',
                });
            } catch (err) {
                console.error('Export Excel failed', err);
                Swal.fire({
                    title: 'Export Failed',
                    text: 'An error occurred while exporting to Excel. Please try again later.',
                    icon: 'error',
                });
            } finally {
                btn.prop('disabled', false).text('Export Excel');
                $('#downloadCartBtn').prop('disabled', false);
                $('#clearCartBtn').prop('disabled', false);
            }
        });

        // 🔹 init awal
        $(document).ready(function() {
            renderCartCount();
            renderCartItems();
        });

    })();
</script>

<!-- <script>
    (function() {
        const CART_KEY = 'document_cart';

        const getCart = () => JSON.parse(sessionStorage.getItem(CART_KEY) || '[]');
        const saveCart = c => sessionStorage.setItem(CART_KEY, JSON.stringify(c));

        const renderCartCount = () => {
            const badge = document.getElementById('cartCount');
            if (badge) badge.textContent = getCart().length;
        };

        const renderCartItems = () => {
            const container = document.getElementById('cartItemsContainer');
            const cart = getCart();
            if (!container) return;

            if (!cart.length) {
                container.innerHTML = '<p class="text-muted">No documents in cart.</p>';
                return;
            }

            container.innerHTML = `
            <ul class="list-group">
                ${cart.map(item => `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        ${item.filename}
                        <button class="btn btn-sm btn-danger remove-cart-item" data-id="${item.id}">Remove</button>
                    </li>`).join('')}
            </ul>`;
        };

        const setAddToCartButtonState = (id, added) => {
            const btns = document.querySelectorAll(`.add-to-cart-btn[data-id="${id}"]`);
            btns.forEach(btn => {
                btn.classList.toggle('btn-success', added);
                btn.classList.toggle('btn-primary', !added);
                btn.title = added ? 'Added to cart' : 'Add to cart';
            });
        };

        const syncCartButtons = () => {
            const cart = getCart();
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                const id = btn.dataset.id;
                const inCart = cart.some(item => item.id === id);
                setAddToCartButtonState(id, inCart);
            });
            renderCartCount();
        };

        const addToCart = item => {
            const cart = getCart();
            if (!cart.find(i => i.id === item.id)) {
                cart.push(item);
                saveCart(cart);
            }
            setAddToCartButtonState(item.id, true);
            renderCartCount();
        };

        const removeFromCart = id => {
            const cart = getCart().filter(i => i.id !== id);
            saveCart(cart);
            setAddToCartButtonState(id, false);
            renderCartCount();
        };

        const clearCart = () => {
            saveCart([]);
            document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
            });
            renderCartCount();
            renderCartItems();
        };

        // 🔹 Toggle per-item Add/Remove
        $(document).on('click', '.add-to-cart-btn', function() {
            const id = $(this).data('id');
            const filename = $(this).data('filename');
            const cart = getCart();
            const exists = cart.find(i => i.id === id);

            exists ? removeFromCart(id) : addToCart({
                id,
                filename
            });
            renderCartItems();
        });

        // 🔹 Remove item dari modal cart
        $(document).on('click', '.remove-cart-item', function() {
            const id = $(this).data('id');
            removeFromCart(id);
            renderCartItems();
        });

        // 🔹 Clear semua
        $('#clearCartBtn').on('click', clearCart);

        // 🔹 Tampilkan modal cart
        $('#openCartBtn').on('click', renderCartItems);

        // 🔹 Add All di halaman aktif saja
        $('#addAllToCartBtn').on('click', function() {
            const table = $('#datable_5').DataTable();
            const rows = table.rows({
                page: 'current'
            }).nodes();
            const buttons = $(rows).find('.add-to-cart-btn');
            const cart = getCart();

            let addedCount = 0;
            buttons.each(function() {
                const id = $(this).data('id');
                const filename = $(this).data('filename');
                const exists = cart.find(i => i.id === id);
                if (!exists) {
                    cart.push({
                        id,
                        filename
                    });
                    addedCount++;
                }
            });

            saveCart(cart);
            renderCartCount();
            renderCartItems();
            syncCartButtons();

            alert(addedCount === 0 ? 'Semua dokumen di halaman ini sudah ada di cart.' : `${addedCount} dokumen berhasil ditambahkan ke cart.`);
        });

        // 🔹 Sinkronkan tombol setiap kali DataTables render ulang
        $('#datable_5').on('draw.dt', syncCartButtons);

        // 🔹 Download handler (tetap)
        $('#downloadCartBtn').on('click', async function() {
            const cart = getCart();
            if (!cart.length) {
                alert('Cart is empty');
                return;
            }

            const progressModal = $('#downloadProgressModal');
            const statusEl = document.getElementById('downloadStatus');
            progressModal.modal('show');
            statusEl.textContent = 'Preparing files for download. Please wait...';

            try {
                const resp = await fetch('', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        ids: cart.map(i => i.id)
                    }),
                });
                if (!resp.ok) throw new Error('Server error');

                const blob = await resp.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                const today = new Date();
                const formattedDate = today.toLocaleDateString('id-ID').replace(/\//g, '-');
                a.href = url;
                a.download = `document_${formattedDate}.zip`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);

                clearCart();
                renderCartItems();
                statusEl.textContent = 'Download complete!';
                setTimeout(() => progressModal.modal('hide'), 1200);
                $('#cartModal').modal('hide');
            } catch (err) {
                console.error('Batch download failed', err);
                alert('Batch download failed. ' + (err.message || ''));
                progressModal.modal('hide');
            } finally {
                statusEl.textContent = 'Preparing files for download. Please wait...';
            }
        });

        // 🔹 Init awal
        $(document).ready(function() {
            renderCartCount();
            renderCartItems();
            syncCartButtons();
        });
    })();
</script> -->
<!-- <script>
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
                if (!data.success && data.duplicate) {
                    alert(data.message);
                    assembledCount++;
                    return;
                }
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
</script> -->




<?= $this->endSection(); ?>