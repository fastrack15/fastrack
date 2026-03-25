<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin="" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css">
<style>
    #map {
        height: 80vh
    }

    .leaflet-popup-content b {
        font-weight: 700 !important;
    }

    input[type="month"]::-webkit-calendar-picker-indicator {
        filter: brightness(0) invert(1);
    }

    #table-ppjt td,
    #table-teknis td,
    #table-operasi-laik td,
    #table-operasi-kepmen td {
        border: none !important;
        padding: 0;
    }

    #table-konstruksi * {
        font-size: 10px;
        padding: 0.25rem;
    }
</style>

</style>
<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="col-md-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm shadow-hover-lg bg-primary" style="border-radius: 15px;">
                <div class="card-header px-3 pt-1 pb-0 text-white">
                    <div class="row">
                        <div class="col-md-8">
                            Panjang Jalan Tol Trans Sumatera
                        </div>
                        <div class="col-md-4 text-right">
                            <button class="btn btn-xs" data-toggle="modal" data-target="#modalJTTS"><i data-feather="maximize-2" style="width: 1rem; color: white;"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card-body px-3 py-1">
                    <div class="row">
                        <div class="col-md-9">
                            <h5 class="text-white font-weight-bold"><?= number_format($panjang_JTTS, 0, ',', '.') ?> km</h5>
                        </div>
                        <div class="col-md-3 p-0">
                            <h5 class="text-white font-weight-bold"><?= $total_JTTS ?> ruas</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input class="btn btn-xs btn-primary rounded-pill" type="month" id="datePicker" value="<?= date('Y-m') ?>" />

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm shadow-hover-lg my-1" style="border-radius: 15px;">
                <div class="card-body px-3 py-1">
                    <div class="row">
                        <div class="col-md-3 d-flex justify-content-center align-items-center">
                            <img src="<?= base_url() ?>/img/motorway.png" alt="" width="30">
                        </div>
                        <div class="col-md-9">
                            <div class="row ">
                                <div class="col-md-9">
                                    <p class="text-dark">Jalan Tol Telah Kontruksi</p>
                                </div>
                                <div class="col-md-3 text-right">
                                    <button class="btn btn-xs" data-toggle="modal" data-target="#modalJTTK"><i data-feather="maximize-2" style="width: 1rem;"></i></button>
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-6">
                                    <h5 class="text-dark font-weight-bold">
                                        <?= number_format($panjang_JTTK, 0, ',', '.') ?> km
                                    </h5>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-dark text-right font-weight-bold">
                                        <?= $total_JTTK ?> ruas
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm shadow-hover-lg my-1" style="border-radius: 15px;">
                <div class="card-body px-3 py-1">
                    <div class="row">
                        <div class="col-md-3 d-flex justify-content-center align-items-center">
                            <img src="<?= base_url() ?>/img/road.png" alt="" width="30">
                        </div>
                        <div class="col-md-9">
                            <div class="row ">
                                <div class="col-md-9">
                                    <p class="text-dark">Jalan Tol Terbangun</p>
                                </div>
                                <div class="col-md-3 text-right">
                                    <button class="btn btn-xs" data-toggle="modal" data-target="#modalJTTB"><i data-feather="maximize-2" style="width: 1rem;"></i></button>
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-6">
                                    <h5 class="text-dark font-weight-bold">
                                        <?= number_format($panjang_JTTB, 0, ',', '.') ?> km
                                    </h5>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-dark text-right font-weight-bold">
                                        <?= $total_JTTB ?> ruas
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm shadow-hover-lg my-1" style="border-radius: 15px;">
                <div class="card-body px-3 py-1">
                    <div class="row">
                        <div class="col-md-3 d-flex justify-content-center align-items-center">
                            <img src="<?= base_url() ?>/img/tollroad.png" alt="" width="30">
                        </div>
                        <div class="col-md-9">
                            <div class="row ">
                                <div class="col-md-9">
                                    <p class="text-dark">Jalan Tol Beroperasi</p>
                                </div>
                                <div class="col-md-3 text-right">
                                    <button class="btn btn-xs" data-toggle="modal" data-target="#modalJTO"><i data-feather="maximize-2" style="width: 1rem;"></i></button>
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-6">
                                    <h5 class="text-dark font-weight-bold">
                                        <?= number_format($panjang_JTO, 0, ',', '.') ?> km
                                    </h5>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-dark text-right font-weight-bold">
                                        <?= $total_JTO ?> ruas
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm shadow-hover-lg my-1" style="border-radius: 15px;">
                <div class="card-body px-3 py-1">
                    <div class="row">
                        <div class="col-md-3 d-flex justify-content-center align-items-center">
                            <img src="<?= base_url() ?>/img/barrier.png" alt="" width="30">
                        </div>
                        <div class="col-md-9">
                            <div class="row ">
                                <div class="col-md-12">
                                    <p class="text-dark">Jalan Tol Sedang Kontruksi</p>
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-6">
                                    <h5 class="text-dark font-weight-bold">
                                        <?= $panjang_JTSK ?> km
                                    </h5>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-dark text-right font-weight-bold">
                                        <?= $total_JTSK ?> ruas
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-md-6 text-center">
                            <button class="btn btn-xs btn-primary btn-block font-weight-bold rounded-pill" data-toggle="modal" data-target="#modalJTSK">Progres</button>
                        </div>
                        <div class="col-md-6 text-center">
                            <button class="btn btn-xs btn-primary btn-block font-weight-bold rounded-pill" data-toggle="modal" data-target="#modalIsu">Isu dan Tindaklanjut</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm shadow-hover-lg my-1" style="border-radius: 15px;">
                <div class="card-body px-3 py-1">
                    <div class="row pt-2">
                        <div class="col-sm-3 px-2"><button class="btn btn-xs btn-primary font-weight-bold btn-block rounded-pill" style="font-size: 8px;">Tol Terbangun</button></div>
                        <div class="col-sm-3 px-2"><button class="btn btn-xs btn-primary font-weight-bold btn-block rounded-pill" style="font-size: 8px;">Tol Beroperasi</button></div>
                        <div class="col-sm-3 px-2"><button class="btn btn-xs btn-primary font-weight-bold btn-block rounded-pill" style="font-size: 8px;">Biaya Investasi</button></div>
                        <div class="col-sm-3 px-2"><button class="btn btn-xs btn-primary font-weight-bold btn-block rounded-pill" style="font-size: 8px;">Saldo PMN</button></div>
                    </div>
                    <div class="row">
                        <div id="pmnChart" style="width: 100%; height: 250px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-md-8">
    <div id="map"></div>
</div>

<!-- Modal Streaming Video -->
<div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <iframe id="videoFrame"
                    src=""
                    width="100%" height="600"
                    frameborder="0"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</div>

<!-- Modal JTTS -->
<?= $this->include('modals/modal_jtts') ?>

<!-- Modal JTTK -->
<?= $this->include('modals/modal_jttk') ?>

<!-- Modal JTTB -->
<?= $this->include('modals/modal_jttb') ?>

<!-- Modal JTO -->
<?= $this->include('modals/modal_jto') ?>

<!-- Modal JTSK -->
<?= $this->include('modals/modal_jtsk') ?>

<!-- Modal Isu -->
<?= $this->include('modals/modal_polyline') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- EchartJS -->
<script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
<!-- File JS Eksternal -->
<script src="<?= base_url('js/map.js') ?>"></script>
<!-- EchartJS -->
<script>
    var chart = echarts.init(document.getElementById('pmnChart'));

    var option = {
        grid: {
            left: 60,
            right: 60,
            top: 20, // ruang atas lebih kecil
        },
        tooltip: {
            trigger: 'axis',
            axisPointer: {
                type: 'shadow'
            }
        },
        legend: {
            data: ['Alokasi', 'Realisasi', 'Kumulatif']
        },
        xAxis: {
            type: 'category',
            data: ['2014', '2015', '2016', '2017', '2018', '2019', '2020', '2021', '2022', '2023', '2024', '2025']
        },
        yAxis: [{
                type: 'value',
            },
            {
                type: 'value',
                position: 'right'
            }
        ],
        series: [{
                name: 'Alokasi',
                type: 'bar',
                stack: 'total',
                itemStyle: {
                    color: '#D8F5C8'
                },
                data: [5000, 11000, 25000, 15000, 12000, 8000, 18000, 15000, 10000, 7000, 5000, 3000]
            },
            {
                name: 'Realisasi',
                type: 'bar',
                stack: 'total',
                itemStyle: {
                    color: '#1E3A8A'
                },
                data: [1000, 3000, 10000, 5000, 2000, 5000, 3000, 4000, 3500, 2500, 2000, 1500]
            },
            {
                name: 'Kumulatif',
                type: 'line',
                yAxisIndex: 1,
                smooth: true,
                itemStyle: {
                    color: '#000000ff'
                },
                data: [1000, 3000, 4000, 10000, 14000, 18000, 20000, 24000, 26000, 27000, 29000, 30000]
            }
        ]
    };

    chart.setOption(option);

    window.addEventListener('resize', function() {
        chart.resize();
    });
</script>
<!-- custom JS -->
<script>
    let dataFilter = document.getElementById('datePicker');

    dataFilter.addEventListener('change', function() {
        const selectedDate = this.value;
        console.log('Selected month:', selectedDate);
    });

    function reverseDate(params) {
        return params.split('-').reverse().join('-')
    }

    async function test(kodeRuas) {
        try {
            const response = await fetch(`/beranda/map/detail/${kodeRuas}`)
            const data = await response.json()
            const tablePPJT = document.getElementById('table-ppjt');
            const tableTeknis = document.getElementById('table-teknis')
            const tableOperasiLaik = document.getElementById('table-operasi-laik');
            const tableOperasiKepmen = document.getElementById('table-operasi-kepmen');
            const tableKonstruksi = document.getElementById('table-konstruksi');
            const progresPembebasanLahan = document.getElementById('progres-pembebasan-lahan');
            const progresKonstruksi = document.getElementById('progres-konstruksi');

            // RESET TABLE
            tablePPJT.innerHTML = ''
            tableTeknis.innerHTML = ''
            tableOperasiLaik.querySelector('tbody').innerHTML = ''
            tableOperasiKepmen.querySelector('tbody').innerHTML = ''
            tableKonstruksi.querySelector('tbody').innerHTML = ''
            progresPembebasanLahan.innerHTML = ''
            progresKonstruksi.innerHTML = ''

            // CEK DATA
            if (!data.ruas) {
                tablePPJT.innerHTML = `
                <tbody>
                    <tr>
                        <td class="text-center text-danger">
                            Data tidak ditemukan
                        </td>
                    </tr>
                </tbody>
            `

                tableTeknis.innerHTML = `
                <tbody>
                    <tr>
                        <td class="text-center text-danger">
                            Data tidak ditemukan
                        </td>
                    </tr>
                </tbody>
            `


                return
            }

            if (!data.kontrak || data.kontrak.length === 0) {
                tableKonstruksi.querySelector('tbody').innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger">
                        Data tidak ditemukan
                    </td>
                </tr>
            `
            }

            const ekuitas = data.ruas.ekuitas
            const nilaiInvestasi = data.ruas.nilai_investasi
            const pinjaman = data.ruas.pinjaman
            let equity = Math.round((ekuitas / nilaiInvestasi) * 100)
            let debt = Math.round((pinjaman / nilaiInvestasi) * 100)

            let tanggalPPJT = reverseDate(data.ruas.tanggal_ppjt)
            let tanggalAmandemen = reverseDate(data.ruas.tanggal_amandemen)
            let tanggalSPMK = reverseDate(data.ruas.spmk)
            let tanggalPembebasan = reverseDate(data.ruas.tanggal_pembebasan)
            let tanggalKonstruksi = reverseDate(data.ruas.mulai_konstruksi)

            // table ppjt
            // reset isi tabel
            tablePPJT.innerHTML = '<tbody></tbody>';
            const tbodyPPJT = tablePPJT.querySelector('tbody')

            // BARIS PANJANG RUAS
            tbodyPPJT.innerHTML += `
                <tr>
                    <td>Panjang Ruas</td>
                    <td>:</td>
                    <td class="pl-1"> ${Math.round(data.ruas.panjang)} KM</td>
                </tr>
            `;

            // BARIS SEKSI (LOOP)
            let index = 0;
            data.seksi.forEach(seksi => {
                const huruf = String.fromCharCode(97 + index)
                tbodyPPJT.innerHTML += `
                    <tr>
                        <td class="pl-30">${huruf}. ${seksi.seksi}</td>
                        <td>:</td>
                        <td class="pl-1"> ${Math.round(seksi.panjang_seksi)} KM</td>
                    </tr>
                `;
                index++;
            });

            tbodyPPJT.innerHTML += `
                    <tr>
                        <td>Biaya Investasi</td>
                        <td>:</td>
                        <td class="pl-1">Rp ${Math.round(data.ruas.nilai_investasi)} Miliar</td>
                    </tr>
                    <tr>
                        <td>Struktur Pendanaan</td>
                        <td>:</td>
                        <td class="pl-1">${equity}% Equity,${debt}% Debt</td>
                    </tr>
                    <tr>
                        <td>Tipe Investasi</td>
                        <td>:</td>
                        <td class="pl-1 text-capitalize">${data.ruas.tipe_investasi}</td>
                    </tr>
                     <tr>
                        <td>Nomor & Tanggal PPJT</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.no_ppjt}, ${tanggalPPJT}</td>
                    </tr>
                     <tr>
                        <td>Amandemen PPJT Terakhir</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.amandemen}, ${tanggalAmandemen}</td>
                    </tr>
                     <tr>
                        <td>Masa Konsesi</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.konsesi} Tahun</td>
                    </tr>
                     <tr>
                        <td>Tanggal SPMK</td>
                        <td>:</td>
                        <td class="pl-1">${tanggalSPMK}</td>
                    </tr>
                     <tr>
                        <td>Waktu Pembebasan Lahan</td>
                        <td>:</td>
                        <td class="pl-1">${tanggalPembebasan}</td>
                    </tr>
                     <tr>
                        <td>Waktu Konstruksi</td>
                        <td>:</td>
                        <td class="pl-1">${tanggalSPMK}</td>
                    </tr>
            `;

            // table teknis
            tableTeknis.innerHTML = '<tbody></tbody>'
            const tbodyTeknis = tableTeknis.querySelector('tbody')
            tbodyTeknis.innerHTML += `
                    <tr>
                        <td>Kecepatan Rencana</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.kecepatan_rencana} KM/JAM</td>
                    </tr>
                    <tr>
                        <td>Jenis Perkerasan</td>
                        <td>:</td>
                        <td class="pl-1 text-capitalize">${data.ruas.jenis_perkerasan}</td>
                    </tr>
                    <tr>
                        <td>Simpang Susun</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.simpang_susun} UNIT</td>
                    </tr>
                    <tr>
                        <td>Junction</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.junction} UNIT</td>
                    </tr>
                    <tr>
                        <td>Gerbang Tol</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.gerbang_tol} UNIT</td>
                    </tr>
                    <tr>
                        <td>TIP</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.tip} UNIT</td>
                    </tr>
                    <tr>
                        <td>At Grade</td>
                        <td>:</td>
                        <td class="pl-1">${Math.round(data.ruas.grade)} KM</td>
                    </tr>
                    <tr>
                        <td>Jumlah Underbridge</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.underbridge} UNIT</td>
                    </tr>
                    <tr>
                        <td>Jumlah Underpass</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.underpass} UNIT</td>
                    </tr>
                    <tr>
                        <td>Jumlah Overpass</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.overpass} UNIT</td>
                    </tr>
                    <tr>
                        <td>Jumlah JPO</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.jpo} UNIT</td>
                    </tr>
                    <tr>
                        <td>Jumlah Box Underpass</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.box_underpass} UNIT</td>
                    </tr>
                    <tr>
                        <td>Jumlah Box Culvert</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.box_culvert} UNIT</td>
                    </tr>
                    <tr>
                        <td>Jumlah CSP</td>
                        <td>:</td>
                        <td class="pl-1">${data.ruas.csp} UNIT</td>
                    </tr>
            `;

            // table konstruksi
            const tbodyKonstruksi = tableKonstruksi.querySelector('tbody')

            data.kontrak.forEach(kontrak => {
                tbodyKonstruksi.innerHTML += `
                <tr>
                    <td style="max-width:100px;">
                        <div class="text-truncate" title="${kontrak.paket_kontrak}">
                            ${kontrak.paket_kontrak}
                        </div>
                    </td>
                    <td style="max-width:100px;">
                        <div class="text-truncate" title="${kontrak.kontraktor}">
                            ${kontrak.kontraktor}
                        </div>
                    </td>
                    <td style="max-width:100px;">
                        <div class="text-truncate" title="${kontrak.konsultan_rta}">
                            ${kontrak.konsultan_rta}
                        </div>
                    </td>
                    <td style="max-width:100px;">
                        <div class="text-truncate" title="${kontrak.supervisi}">
                            ${kontrak.supervisi}
                        </div>
                    </td>
                    <td class="text-center">
                        Rp ${Math.round(kontrak.nilai_kontrak).toLocaleString()} M
                    </td>
                    <td class="text-center">
                        ${Math.round(kontrak.progres_lahan_kontrak)}%
                    </td>
                    <td class="text-center">
                        ${Math.round(kontrak.progres_konstruksi_kontrak)}%
                    </td>
                </tr>
            `;
            });

            // table operasi laik
            const tbodyOperasi = tableOperasiLaik.querySelector('tbody')
            let ind = 0;
            data.seksi.forEach(seksi => {
                const data = String.fromCharCode(97 + ind)
                tbodyOperasi.innerHTML += `
                    <tr>
                        <td class="pl-3">${data}. ${seksi.seksi}</td>
                        <td class="text-center">:</td>
                        <td class="text-center">${seksi.slfo}</td>
                    </tr>
                `;
                ind++;
            });

            // table operasi kepmen
            const tbodyOperasiKepmen = tableOperasiKepmen.querySelector('tbody')
            let indexing = 0;
            data.seksi.forEach(seksi => {
                const data = String.fromCharCode(97 + indexing)
                tbodyOperasiKepmen.innerHTML += `
                    <tr>
                        <td class="pl-3">${data}. ${seksi.seksi}</td>
                        <td class="text-center">:</td>
                        <td class="text-center">${seksi.kepmen_operasi}</td>
                    </tr>
                `;
                indexing++;
            });

            // progres pembebasan lahan dan konstruksi
            progresPembebasanLahan.innerHTML = `Progress Pembebasan Lahan : ${Math.round(data.progress.progres_lahan)}%`
            progresKonstruksi.innerHTML = `Progress Konstruksi : ${Math.round(data.progress.progres_konstruksi)}%`
        } catch (error) {
            console.error('Error fetching Pop Up:', error);
        }
    }

    // test('2');
</script>
<?= $this->endSection() ?>