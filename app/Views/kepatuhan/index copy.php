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
        font-size: 9px;
        text-align: center;
        font-weight: 600;
    }

    /* KOLOM DOKUMEN */
    .table-compact td.col-doc {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* KOLOM KECIL */
    .table-compact td.col-small {
        text-align: center;
        font-size: 9px;
    }

    .table-compact td.col-no {
        text-align: center;
    }

    /* BARIS CATEGORY */
    .table-compact .table-category td {
        font-size: 10px;
        font-weight: 600;
    }
</style>
<?= $this->endSection(); ?>


<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-inv alert-inv-success alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-check-circle"></i></span> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="table-wrap small">
                <table class="table table-bordered table-hover table-sm table-compact mb-0">
                    <colgroup>
                        <col style="width:40px"> <!-- No -->
                        <col style="width:260px"> <!-- Dokumen -->
                        <col style="width:80px"> <!-- Frekuensi -->
                        <col style="width:90px"> <!-- Cut Off -->
                        <?php foreach ($ruasList as $ruas => $key): ?>
                            <col style="width:55px">
                        <?php endforeach ?>
                    </colgroup>
                    <thead class="bg-primary">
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
                        <?php foreach ($categories as $category): ?>
                            <tr class="table-category">
                                <td class="col-no"><?= $no++ ?></td>
                                <td colspan="13"><?= esc($category['name']) ?></td>
                            </tr>
                            <?php foreach ($groupedCriterias[$category['id']] ?? [] as $criteria): ?>
                                <tr>
                                    <td class="col-no"></td>
                                    <td class="col-small" style="text-align: start;" title="<?= esc($criteria['name']) ?>">
                                        <?= esc($criteria['name']) ?>
                                    </td>
                                    <td class="col-small"><?= ucfirst(esc($criteria['frequency'])) ?></td>
                                    <td class="col-small"><?= esc($criteria['cutoff_label']) ?></td>
                                    <?php foreach ($ruasList as $ruasName => $ruasId): ?>
                                        <td class="col-small">
                                            <?= statusIcon($tracking[$criteria['id']][$ruasName] ?? false) ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                            <?php endforeach; ?>

                        <?php endforeach; ?>
                        <tr class="table-category">
                            <td colspan="4" class="text-center fw-bold">
                                Percentage
                            </td>

                            <?php foreach ($ruasList as $ruasName => $ruasId): ?>
                                <?php
                                $percent = $ruasPercent[$ruasName] ?? 0;
                                ?>
                                <td class="col-small fw-bold">
                                    <?= $percent ?>%
                                </td>
                            <?php endforeach; ?>
                        </tr>

                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>