<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<style>
    .table-compact {
        font-size: 10px;
        table-layout: fixed;
        width: 100%;
    }

    .table-compact th,
    .table-compact td {
        padding: 2px 4px !important;
        vertical-align: middle;
        white-space: nowrap;
    }

    /* HEADER */
    .table-compact thead th {
        font-size: 10px;
        text-align: center;
        font-weight: 600;
    }

    /* NO */
    .col-no {
        width: 40px;
        text-align: center;
        font-size: 10px !important;
    }

    /* DOKUMEN */
    .col-doc {
        width: 260px;
        max-width: 260px;
        text-align: left;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 10px !important;
    }

    /* KOLOM KECIL */
    .col-small {
        width: 70px;
        text-align: center;
        font-size: 10px !important;
    }

    /* CATEGORY & FOOTER */
    .table-category td {
        font-weight: 600;
        background: #f3f3f3;
    }

    /* ICON */
    .table-compact i,
    .table-compact .btn {
        font-size: 11px;
        padding: 0 4px;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-compact mb-0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="col-no text-white">No</th>
                            <th class="col-doc text-white">Dokumen</th>
                            <th class="col-small text-white">Frekuensi</th>
                            <th class="col-small text-white">Cut Off</th>
                            <?php foreach ($ruasList as $ruas => $key): ?>
                                <th class="col-small text-white"><?= esc($ruas) ?></th>
                            <?php endforeach ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($criterias as $criteria): ?>
                            <tr>
                                <td class="col-no"><?= $no++ ?></td>

                                <td class="col-doc">
                                    <?= esc($criteria['name']) ?>
                                </td>

                                <td class="col-small">
                                    <?= ucfirst(esc($criteria['frequency'])) ?>
                                </td>

                                <td class="col-small">
                                    <?= esc($criteria['cutoff_label']) ?>
                                </td>

                                <?php foreach ($ruasList as $ruasName => $ruasId): ?>
                                    <td class="col-small">
                                        <?php $item = $tracking[$criteria['id']][$ruasName] ?? null; ?>

                                        <?php if ($item && $item['data']): ?>

                                            <?php
                                            $doc = $item['data'];
                                            $status = $item['status'];
                                            $code = $doc['document_code'] ?? '';
                                            $parts = explode('/', trim($code, '/'));
                                            $middle = array_slice($parts, 1, -1);
                                            $result = implode('/', $middle);
                                            $filename = basename($doc['filename'] ?? '');
                                            $path = 'uploads/' . $result . '/' . $filename;
                                            ?>

                                            <a href="javascript:void(0)"
                                                class="<?= $status === 'patuh' ? 'text-success' : 'text-danger' ?> preview-btn"
                                                data-file="<?= base_url($path) ?>"
                                                title="<?= esc($doc['filename'] ?? '') ?>">

                                                <?= $status === 'patuh' ? '✓' : '✘' ?>

                                            </a>

                                        <?php else: ?>
                                            <span class="text-danger">✘</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>

                        <!-- PERCENTAGE -->
                        <tr class="table-category">
                            <td colspan="4" class="text-center">
                                Percentage
                            </td>
                            <?php foreach ($ruasList as $ruasName => $ruasId): ?>
                                <td class="col-small">
                                    <?= $ruasPercent[$ruasName] ?? 0 ?>%
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<!-- DOCUMENT PREVIEW MODAL -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close text-dark" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body p-0" style="height:80vh;">
                <iframe id="previewFrame"
                    src=""
                    width="100%"
                    height="100%"
                    style="border:0;">
                </iframe>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const buttons = document.querySelectorAll(".preview-btn");
        const iframe = document.getElementById("previewFrame");

        buttons.forEach(btn => {
            btn.addEventListener("click", function() {
                const fileUrl = this.getAttribute("data-file");
                iframe.src = fileUrl;
                $('#previewModal').modal('show');
            });
        });

        // Clear iframe saat modal ditutup
        $('#previewModal').on('hidden.bs.modal', function() {
            iframe.src = "";
        });

    });
</script>
<?= $this->endSection(); ?>