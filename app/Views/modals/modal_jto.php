<style>
    /* Ellipsis */
    .text-ellipsis {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
        vertical-align: middle;
    }

    /* Scroll container */
    .table-scroll {
        max-height: 700px;
        overflow-y: auto;
        position: relative;
    }

    /* Penting: pisahkan border agar sticky bersih */
    .table-scroll table {
        border-collapse: separate !important;
        border-spacing: 0;
        margin-bottom: 0;
    }

    /* Sticky header – super clean */
    .table-scroll thead th {
        position: sticky;
        top: 0;
        z-index: 100;
        background-color: #3A55B1;
        /* bg-primary */
        background-clip: padding-box;
        /* cegah bleed */
    }

    /* Tambahan: tutup celah border atas body */
    .table-scroll tbody tr:first-child td {
        border-top: 0;
    }
</style>



<!-- Modal -->
<div class="modal fade" id="modalJTO" tabindex="-1" aria-labelledby="modalJTOLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalJTOLabel">Jalan Tol Beroperasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="table-scroll">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr class="text-center">
                                <th class="text-white font-weight-bold p-1">No</th>
                                <th class="text-white font-weight-bold p-1">Ruas</th>
                                <th class="text-white font-weight-bold p-1">Seksi</th>
                                <th class="text-white font-weight-bold p-1">Panjang</th>
                                <th class="text-white font-weight-bold p-1">PHO</th>
                                <th class="text-white font-weight-bold p-1">FHO</th>
                                <th class="text-white font-weight-bold p-1">SLFO</th>
                                <th class="text-white font-weight-bold p-1">KepMen<br>Operasi</th>
                                <th class="text-white font-weight-bold p-1">Leger<br>Jalan</th>
                            </tr>
                        </thead>

                        <tbody class="text-center">
                            <?php foreach ($data_ruas_JTO as $ruas): ?>
                                <tr>
                                    <td class="p-1"><?= esc($ruas['kode_ruas']) ?></td>

                                    <td class="p-1 text-left" style="width:70px">
                                        <span class="text-ellipsis"
                                            data-toggle="tooltip"
                                            title="<?= esc($ruas['nama_ruas']) ?>">
                                            <?= esc($ruas['nama_ruas']) ?>
                                        </span>
                                    </td>

                                    <td class="p-1 text-left" style="width:70px">
                                        <span class="text-ellipsis"
                                            data-toggle="tooltip"
                                            title="<?= esc($ruas['seksi']) ?>">
                                            <?= esc($ruas['seksi']) ?>
                                        </span>
                                    </td>

                                    <td class="p-1"><?= number_format(round($ruas['panjang_seksi']), 0, ',', '.') ?> km</td>
                                    <td class="p-1"><?= esc($ruas['pho']) ?></td>
                                    <td class="p-1"><?= esc($ruas['fho']) ?></td>
                                    <td class="p-1"><?= esc($ruas['slfo']) ?></td>
                                    <td class="p-1"><?= esc($ruas['kepmen_operasi']) ?></td>
                                    <td class="p-1"><?= esc($ruas['leger_jalan']) ?></td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>

            </div>


        </div>
    </div>
</div>