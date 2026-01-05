<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<!-- Data Table CSS -->
<link href="<?= base_url('vendors/datatables.net-dt/css/jquery.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('vendors/datatables.net-responsive-dt/css/responsive.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<!-- select2 CSS -->
<link href="<?= base_url('vendors/select2/dist/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />
<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header bg-secondary">
            <div class="d-flex justify-content-between">
                <h4 class="text-uppercase font-weight-bold text-white">Edit Document</h4>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    <form method="post" action="<?= base_url('beranda/document/update/' . $document['id']) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $document['id'] ?>">
                        <input type="hidden" name="previous_url" value="<?= $previousUrl ?>">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="filename">Filename</label>
                                <?php
                                $editName = explode('.', $document['filename']);
                                $nameOnly = $editName[0];
                                ?>
                                <input class="form-control" id="filename" name="filename" value="<?= $nameOnly ?>" type="text">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="subject">Subject</label>
                                <input class="form-control" id="subject" value="<?= $document['subject'] ?>" name="subject" type="text">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="documentDate">Document Date</label>
                                <input class="form-control" id="documentDate" name="document_date" value="<?= $document['document_date'] ?>" type="date">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="place">Place</label>
                                <select name="ruas_id" id="ruas_id" class="form-control custom-select d-block w-100" name="ruas_id">
                                    <?php foreach ($places as $place): ?>
                                        <option value="<?= $place['id'] ?>" <?= ($place['id'] == $document['ruas_id']) ? 'selected' : '' ?>><?= $place['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="category">Category</label>
                                <select name="category" id="category" class="form-control custom-select d-block w-100" name="category">
                                    <?php foreach ($categories as $parent): ?>
                                        <?php if (!empty($parent['children'])): ?>
                                            <optgroup label="<?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?>">
                                                <?php foreach ($parent['children'] as $child): ?>
                                                    <option value="<?= $child['id'] ?>" <?= ($child['id'] == $document['category_id']) ? 'selected' : '' ?>><?= esc($child['category_code']) ?>. <?= esc($child['name']) ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        <?php else : ?>
                                            <option value="<?= $parent['id'] ?>" <?= ($parent['id'] == $document['category_id']) ? 'selected' : '' ?>><?= esc($parent['category_code']) ?>. <?= esc($parent['name']) ?></option>
                                        <?php endif ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="criteria">Criteria</label>
                                <select name="criteria" id="criteria" class="form-control custom-select d-block w-100" name="criteria">
                                </select>
                            </div>
                        </div>
                        <div class=" row">
                            <div class="col-md-4 form-group">
                                <label for="hardcopy">Hardcopy</label>
                                <select name="hardcopy" id="hardcopy" class="form-control custom-select d-block w-100" name="hardcopy">
                                    <?php foreach ($hardcopies as $hardcopy): ?>
                                        <option value="<?= $hardcopy['id'] ?>" <?= ($hardcopy['id'] == $document['hardcopy_id']) ? 'selected' : '' ?>><?= esc($hardcopy['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="position">Position</label>
                                <input class="form-control" id="position" value="<?= $document['position'] ?>" type="text" name="position">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="input_tags2">Tags</label>
                                <select name="tags[]" id="input_tags2" class="form-control custom-select d-block w-100" multiple="multiple">
                                    <?php if (is_array($tags)): ?>
                                        <?php foreach ($tags as $tag): ?>
                                            <option value="<?= esc($tag) ?>" selected><?= esc($tag) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" name="description" id="description"><?= esc($document['description']) ?></textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">Save</button>
                        <button class="btn btn-danger" type="button" onclick="window.history.back();">Back</button>
                    </form>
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
<script src="<?= base_url() ?>dist/js/dataTables-data.js"></script>
<!-- Select2 JavaScript -->
<script src="<?= base_url('vendors/select2/dist/js/select2.full.min.js') ?>"></script>
<script src="<?= base_url('dist/js/select2-data.js') ?>"></script>

<!-- Load Criteria -->
<script>
    // Debug: log selected category id when user picks an option
    document.addEventListener('DOMContentLoaded', function() {
        const category = document.getElementById('category');

        // When user changes the selection
        if (category) {
            category.addEventListener('change', function(e) {
                const id = this.value;
                loadCriteria(id);
            });

            // On load, populate criteria for the current category and select current criteria
            const initialCategoryId = category.value;
            const initialCriteriaId = <?= json_encode($document['criteria_id'] ?? null) ?>;
            if (initialCategoryId) {
                loadCriteria(initialCategoryId, initialCriteriaId);
            }
        }

        async function loadCriteria(categoryId, selectedCriteriaId = null) {
            try {
                const response = await fetch(`/beranda/getCriteria/${categoryId}`);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                const criteria = await response.json();
                const criteriaList = document.getElementById('criteria');
                criteriaList.innerHTML = '<option value="" disabled selected>-- Select Criteria --</option>'; // Reset options

                criteria.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.criteria_code}. ${item.name}`;
                    if (selectedCriteriaId && String(item.id) === String(selectedCriteriaId)) {
                        option.selected = true;
                    }
                    criteriaList.appendChild(option);
                });
            } catch (error) {
                console.error('Error fetching criteria:', error);
            }
        }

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

<?= $this->endSection(); ?>