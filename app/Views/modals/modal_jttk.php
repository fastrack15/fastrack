<!-- Modal -->
<div class="modal fade" id="modalJTTK" tabindex="-1" aria-labelledby="modalJTTKLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="modalJTTKLabel">Jalan Tol Telah Kontruksi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr class="text-center bg-primary">
                            <th scope="col" class="text-white font-weight-bold p-1">No</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Ruas</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Panjang</th>
                            <th scope="col" class="text-white font-weight-bold p-1">SPMK</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Konsesi</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Status</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Realisasi<br>Investasi</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Alokasi<br>PMN</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Penyerapan<br>PMN</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($data_ruas_JTTK as $dr) : ?>
                            <tr>
                                <td class="p-1"><?= $dr['kode_ruas']; ?></td>
                                <td class="p-1 pl-3 text-left"><?= $dr['nama_ruas']; ?></td>
                                <td class="p-1 pr-3 text-right"><?= number_format(round($dr['panjang']), 0, ',', '.') ?> km</td>
                                <td class="p-1 pr-3 text-right"><?= $dr['spmk'] ?></td>
                                <td class="p-1 pr-3 text-right"><?= $dr['konsesi'] ?> Tahun</td>
                                <td class="p-1 pr-3 text-center"><?= ucfirst($dr['status']) ?></td>
                                <td class="p-1 pr-3 text-right"><?= number_format(round($dr['realisasi_investasi']), 0, ',', '.') ?> M</td>
                                <td class="p-1 pr-3 text-right"><?= number_format(round($dr['alokasi_pmn']), 0, ',', '.') ?> M</td>
                                <td class="p-1 pr-3 text-right"><?= number_format(round($dr['penyerapan_pmn']), 0, ',', '.') ?> M</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>