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
<div class="modal fade" id="modalJTTS" tabindex="-1" aria-labelledby="modalJTTLLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="modalJTTLLabel">Panjang Jalan Tol Trans Sumatera</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            <div class="table-scroll">
                    <table class="table table-bordered mb-0">
                    <thead>
                        <tr class="text-center bg-primary">
                            <th scope="col" class="text-white font-weight-bold p-1">No</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Ruas</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Panjang</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Nilai<br>Investasi</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Ekuitas</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Pinjaman</th>
                            <th scope="col" class="text-white font-weight-bold p-1">FIRR</th>
                            <th scope="col" class="text-white font-weight-bold p-1">EIRR</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Tanggal<br>PPJT</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($data_ruas_JTTS as $dr) : ?>
                            <tr>
                                <td class="p-1"><?= $dr['kode_ruas']; ?></td>
                                <td class="p-1 pl-3 text-left"><?= $dr['nama_ruas']; ?></td>
                                <td class="p-1 pr-3 text-right"><?= number_format(round($dr['panjang'], 0), 0, ',', '.') ?> km</td>
                                <td class="p-1 pr-3 text-right"><?= number_format(round($dr['nilai_investasi'], 0), 0, ',', '.') ?> M</td>
                                <td class="p-1 pr-3 text-right"><?= $dr['ekuitas'] != 0 ? number_format(round($dr['ekuitas'], 0), 0, ',', '.') . ' M' : '-' ?></td>
                                <td class="p-1 pr-3 text-right"><?= $dr['pinjaman'] != 0 ? number_format(round($dr['pinjaman'], 0), 0, ',', '.') . ' M' : '-' ?></td>
                                <td class="p-1 pr-3 text-right"><?= $dr['firr'] != 0 ? round($dr['firr'], 1) . ' %' : '-' ?></td>
                                <td class="p-1 pr-3 text-right"><?= $dr['eirr'] != 0 ? round($dr['eirr'], 1) . ' %' : '-' ?></td>
                                <td class="p-1 pr-3 text-right"><?= $dr['tanggal_ppjt'] != '0000-00-00' ? date('d-m-Y', strtotime($dr['tanggal_ppjt'])) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
</div>