<?php
$tags = $document['tags'] ? explode(' ', $document['tags']) : [];
?>
<form id="editForm" method="post" action="<?= base_url('beranda/document/update/' . $document['id']) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $document['id'] ?>">
    <div class="row">
        <div class="col-md-4 form-group">
            <label for="filename">Filename</label>
            <?php
            $nameOnly = pathinfo($document['filename'], PATHINFO_FILENAME);
            ?>
            <input class="form-control" id="filename_edit" name="filename" value="<?= $nameOnly ?>" type="text">
        </div>
        <div class="col-md-4 form-group">
            <label for="subject_edit">Subject</label>
            <input class="form-control" id="subject_edit" value="<?= $document['subject'] ?>" name="subject" type="text">
        </div>
        <div class="col-md-4 form-group">
            <label for="documentDate_edit">Document Date</label>
            <input class="form-control" id="documentDate_edit" name="document_date" max="<?= date('Y-m-d') ?>" value="<?= $document['document_date'] ?>" type="date">
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 form-group">
            <label for="ruas_edit">Place</label>
            <select name="ruas_id" id="ruas_edit" class="form-control custom-select d-block w-100" name="ruas_id">
                <?php foreach ($places as $place): ?>
                    <option value="<?= $place['id'] ?>" <?= ($place['id'] == $document['ruas_id']) ? 'selected' : '' ?>><?= $place['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 form-group">
            <label for="category_edit">Category</label>
            <select name="category" id="category_edit" class="form-control" data-selected="<?= esc($document['category_id']) ?>">>
            </select>
        </div>
        <div class="col-md-4 form-group">
            <label for="criteria_edit">Criteria</label>
            <select
                name="criteria"
                id="criteria_edit"
                class="form-control"
                data-selected="<?= esc($document['criteria_id']) ?>">
            </select>
        </div>
    </div>
    <div class=" row">
        <div class="col-md-4 form-group">
            <label for="hardcopy_edit">Hardcopy</label>
            <select name="hardcopy" id="hardcopy_edit" class="form-control custom-select d-block w-100" name="hardcopy">
                <?php foreach ($hardcopies as $hardcopy): ?>
                    <option value="<?= $hardcopy['id'] ?>" <?= ($hardcopy['id'] == $document['hardcopy_id']) ? 'selected' : '' ?>><?= esc($hardcopy['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 form-group">
            <label for="position_edit">Position</label>
            <input class="form-control" id="position_edit" value="<?= $document['position'] ?>" type="text" name="position">
        </div>
        <div class="col-md-4 form-group">
            <label for="tags_edit">Tags</label>
            <select name="tags[]" id="tags_edit" class="form-control custom-select d-block w-100" multiple="multiple">
                <?php if (is_array($tags)): ?>
                    <?php foreach ($tags as $tag): ?>
                        <option value="<?= esc($tag) ?>" selected><?= esc($tag) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="description_edit">Description</label>
        <textarea class="form-control" name="description" id="description_edit"><?= esc($document['description']) ?></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Update</button>
</form>
<script>
    (async function() {

        // ✅ Inisialisasi Select2 untuk tags_edit
        $('#tags_edit').select2({
            tags: true,
            tokenSeparators: [',', ' '],
            dropdownParent: $('#editModal')
        });

        // ✅ Fungsi umum untuk memuat loadCriteria sesuai category
        async function loadCategory(ruasId, selectedValue = null) {
            const selectCategory = $('#category_edit');
            selectCategory.html('<option value="">Loading...</option>');

            if (!ruasId) {
                select.html('<option value="">-- Select Category --</option>');
                return;
            }

            try {
                const response = await fetch(`/beranda/getCategory/${ruasId}`);
                const data = await response.json();

                selectCategory.html('<option value="">-- Select Category --</option>');
                // Render daftar kategori
                data.forEach(parent => {
                    if (parent.children && parent.children.length > 0) {
                        const optGroup = document.createElement('optgroup');
                        optGroup.label = `${parent.category_code}. ${parent.name}`;

                        parent.children.forEach(child => {
                            const option = document.createElement('option');
                            option.value = child.id;
                            option.textContent = `${child.category_code}. ${child.name}`;
                            if (selectedValue && selectedValue == child.id) option.selected = true;
                            optGroup.appendChild(option);
                        });

                        selectCategory.append(optGroup);
                    } else {
                        const option = document.createElement('option');
                        option.value = parent.id;
                        option.textContent = `${parent.category_code}. ${parent.name}`;
                        if (selectedValue && selectedValue == parent.id) option.selected = true;
                        selectCategory.append(option);
                    }
                });

            } catch (err) {
                console.error('Error loading Category:', err);
                select.html('<option value="">Gagal load Category</option>');
            }
        }

        // ✅ Fungsi umum untuk memuat criteria sesuai category
        async function loadCriteria(categoryId, selectedValue = null) {
            const select = $('#criteria_edit');
            select.html('<option value="">Loading...</option>');

            if (!categoryId) {
                select.html('<option value="">-- Select Criteria --</option>');
                return;
            }

            try {
                const response = await fetch(`/beranda/getCriteria/${categoryId}`);
                const data = await response.json();

                select.html('<option value="">-- Select Criteria --</option>');
                data.forEach(item => {
                    const opt = $('<option></option>')
                        .val(item.id)
                        .text(`${item.criteria_code}. ${item.name}`);
                    if (selectedValue && selectedValue == item.id) opt.prop('selected', true);
                    select.append(opt);
                });

            } catch (err) {
                console.error('Error loading criteria:', err);
                select.html('<option value="">Gagal load criteria</option>');
            }
        }

        // ✅ Jalankansaat pertama kali file dimuat (setelah modal show)
        const ruasId = $('#ruas_edit').val();
        const selectedCategory = $('#category_edit').data('selected');
        const selectedCriteria = $('#criteria_edit').data('selected');

        await loadCategory(ruasId, selectedCategory);

        if (selectedCategory) {
            await loadCriteria(selectedCategory, selectedCriteria);
        }

        // 🔁 Reload kategori jika "ruas_edit" berubah
        $('#ruas_edit').on('change', function() {
            loadCategory(this.value, null);
        });

        // ✅ Reload criteria saat kategori berubah
        $('#category_edit').on('change', function() {
            loadCriteria(this.value, null);
        });

        // ✅ Tangani submit via AJAX
        $('#editForm').on('submit', function(e) {
            e.preventDefault(); // cegah form submit biasa

            const form = $(this);
            const actionUrl = form.attr('action');
            const formData = form.serialize(); // kirim semua data form

            // Optional: disable tombol update saat loading
            const submitBtn = form.find('button[type="submit"]');
            submitBtn.prop('disabled', true).text('Updating...');

            $.ajax({
                url: actionUrl,
                method: 'POST',
                data: formData,
                success: function(response) {
                    // Jika controller mengembalikan redirect HTML (karena redirect()->to),
                    // response akan berisi HTML halaman baru, jadi kita cukup reload saja
                    $('#editModal').modal('hide'); // tutup modal
                    Swal.fire({
                        title: "Document Updated",
                        text: "The document has been successfully updated.",
                        icon: "success"
                    });
                    $('#datable_5').DataTable().ajax.reload(null, false); // reload tabel tanpa refresh halaman
                },
                error: function(xhr) {
                    console.error('Update gagal:', xhr);
                    Swal.fire({
                        title: "Update Failed",
                        text: xhr.responseJSON?.message || xhr.statusText,
                        icon: "error"
                    });
                },
                complete: function() {
                    submitBtn.prop('disabled', false).text('Update');
                }
            });
        });
    })();
</script>