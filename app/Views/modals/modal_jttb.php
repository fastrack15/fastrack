<!-- Modal -->
<div class="modal fade" id="modalJTTB" tabindex="-1" aria-labelledby="modalJTTBLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalJTTBLabel">Jalan Tol Terbangun</h5>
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
                            <th scope="col" class="text-white font-weight-bold p-1">Mulai<br>Kontruksi</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Akhir<br>Kontruksi</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Jangka<br>Waktu</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Progres<br>Lahan</th>
                            <th scope="col" class="text-white font-weight-bold p-1">Progres<br>Kontruksi</th>
                            <th scope="col" class="text-white font-weight-bold p-1">KM<br>Terbangun</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($data_ruas_JTTB as $ruas) : ?>
                            <tr>
                                <th scope="row" class="p-1"><?= $ruas['kode_ruas'] ?></th>
                                <td class="p-1 text-left"><?= $ruas['nama_ruas']; ?></td>
                                <td class="p-1"><?= number_format(round($ruas['panjang'], 0), 0, ',', '.') ?> km</td>
                                <td class="p-1"><?= $ruas['mulai_konstruksi'] ?></td>
                                <td class="p-1"><?= $ruas['pho'] ?> </td>
                                <td class="p-1">365 </td>
                                <td class="p-1"><?= number_format(round($ruas['progres_lahan'], 2), 2, ',', '.') ?> %</td>
                                <td class="p-1"><?= number_format(round($ruas['progres_konstruksi'], 2), 2, ',', '.') ?> %</td>
                                <td class="p-1"><?= number_format(round($ruas['km_terbangun'], 0), 0, ',', '.') ?> km</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>