<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="hk-row">
        <ol class="list-ol">
            <li>Dokumen yang diupload ke FASTRACK merupakan dokumen final (scan pdf) yang sudah tertanda tangan lengkap atau file (non pdf) yang terupdate.</li>
            <li>Dalam upload dokumen harus sesuai dengan kriteria yang telah ditentukan pada daftar di bawah.</li>
            <li>Apabila ada jenis kriteria dokumen yang belum tersedia, dapat menghubungi admin IT PJT untuk ditambahkan.</li>
        </ol>
    </div>
    <div class="hk-row mt-20">
        <div class="col-sm-6">
            <div class="card">
                <div class="card-header bg-success text-white text-center font-weight-bold">
                    Penulisan Filename Yang Benar (✓)
                </div>
                <div class="card-body" style="padding: 1rem !important;">
                    <ul class="list-ul">
                        <li>2025.04.15 Surat BPJT Penyediaan dan Pelaksanaan Pekerjaan di Luar Lingkup Pekerjaan Pembangunan Jalan Tol Betung - Tempino - Jambi</li>
                        <li>Backup Quantity Item Pekerjaan Rubber Bearing Sheet</li>
                        <li>2025.05.08 BA Klarifikasi & Negoisasi Item Pekerjaan Baru Ruas Betung - Tempino - Jambi Seksi 2A</li>
                        <li>2015.09.02 Surat Keterangan Karyawan PT Hutama Karya (Persero) an Ary Anggara</li>
                        <li>JTHK-TS BANGLAN 1-HK-STR-BC-MR 46+700-SD</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card">
                <div class="card-header bg-danger text-white text-center font-weight-bold">
                    Penulisan Filename Yang Salah (✗)
                </div>
                <div class="card-body" style="padding: 1rem !important;">
                    <ul class="list-ul">
                        <li>326974fab7cc_BM 0702-Tl-221 Penyediaan dan Pelaksanaan Pekerjaan diluar Lingkup Pekerjaan Pembangunan Jalan Tol B (1)</li>
                        <li>10. Rubber Bearing Sheet</li>
                        <li>05. 20250508 BA Klarifikasi & Negoisasi.docx.pdf</li>
                        <li>3. Surat Keterangan</li>
                        <li>Gambar Box Culvert</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="hk-row mt-20">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-dark text-center font-weight-bold" style="background-color: #e0e3e4;">
                    Foldering Dokumen Ruas
                    <p class="font-weight-normal">Document Code : PBG/[Kode Ruas]/[Kode Kategori]/[Kode Kriteria]/[Kode Unik]</p>
                </div>
                <div class="card-body" style="padding: 1rem !important;">
                    <div class="row">
                        <div class="col-sm-4 text-center">
                            <div class="card">
                                <div class="card-body">
                                    <h2>Category</h2>
                                    <ul>
                                        <?php foreach ($categories as $parent): ?>
                                            <?php if (!empty($parent['children'])): ?>
                                                <div class="dropdown d-block m-2">
                                                    <button aria-expanded="false" data-toggle="dropdown" class="btn btn-block btn-primary dropdown-toggle " type="button"><?= $parent['category_code'] ?>. <?= $parent['name'] ?> <span class="caret"></span></button>
                                                    <div role="menu" class="dropdown-menu">
                                                        <?php foreach ($parent['children'] as $child): ?>
                                                            <a class="dropdown-item" href="#" data-category="<?= $child['id'] ?>" data-category-name="<?= $child['name'] ?>">
                                                                <?= $child['category_code'] ?>. <?= $child['name'] ?>
                                                            </a>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            <?php else : ?>
                                                <div class="dropdown d-block m-2">
                                                    <button class="btn btn-block btn-primary" type="button" data-category="<?= $parent['id'] ?>" data-category-name="<?= $parent['name'] ?>">
                                                        <?= $parent['category_code'] ?>. <?= $parent['name'] ?> <span class="caret"></span>
                                                    </button>
                                                </div>
                                            <?php endif ?>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="text-center">Criteria</h2>
                                    <h6 id="category_name" class="text-center mb-2"></h6>
                                    <ul class="list-group" id="criteria-list"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    async function loadCriteria(categoryId, categoryName) {
        try {
            const response = await fetch(`/beranda/getCriteria/${categoryId}`);
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            const criteria = await response.json();
            const criteriaList = document.getElementById('criteria-list');
            const categoryNameSpan = document.getElementById('category_name');
            categoryNameSpan.textContent = '';
            criteriaList.innerHTML = '';

            categoryNameSpan.textContent = categoryName;

            if (criteria.length === 0) {
                categoryName.innerHTML = 'Not Found Category Name'
                criteriaList.innerHTML = '<li class="list-group-item">No criteria available for this category.</li>';
            } else {
                categoryName.innerHTML = categoryName;
                criteria.forEach(item => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item text-dark';
                    li.textContent = `${item.criteria_code}. ${item.name}`;
                    criteriaList.appendChild(li);
                });
            }
        } catch (error) {
            console.error('Error fetching criteria:', error);
        }
    }

    document.querySelectorAll('[data-category]').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const categoryId = this.getAttribute('data-category');
            const categoryName = this.getAttribute('data-category-name');
            loadCriteria(categoryId, categoryName);
        });
    });

    window.addEventListener('DOMContentLoaded', function() {
        let defaultCategory = document.querySelector('[data-category="41"]');
        if (defaultCategory) {
            defaultCategory.click();
        }
    });
</script>
<?= $this->endSection() ?>