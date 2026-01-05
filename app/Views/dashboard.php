<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="col-12">
    <div class="row">
        <div class="col-sm-6">
            <div class="card card-sm">
                <div class="card-header" style="padding-bottom: 0;">
                    <h5>Places</h5>
                </div>
                <div class="card-body">
                    <select class="form-control custom-select d-block w-100" id="filter-dashboard">
                        <option value="0">All</option>
                        <?php foreach ($places as $place) : ?>
                            <option value="<?= $place['id']; ?>"><?= $place['name']; ?></option>
                        <?php endforeach ?>
                    </select>

                    <div class="card-group hk-dash-type-2 mt-3">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-5">
                                    <div>
                                        <span class="d-block font-15 text-dark font-weight-500">Total Project</span>
                                    </div>
                                </div>
                                <div>
                                    <span class="d-block display-4 text-dark mb-5 counter-anim" id="count-ruas"></span>
                                    <small class="d-block">Ruas</small>
                                </div>
                            </div>
                        </div>
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-5">
                                    <div>
                                        <span class="d-block font-15 text-dark font-weight-500">Documents</span>
                                    </div>
                                </div>
                                <div>
                                    <span class="d-block display-4 text-dark mb-5 counter-anim" id="count-document"></span>
                                    <small class="d-block">Files</small>
                                </div>
                            </div>
                        </div>
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-5">
                                    <div>
                                        <span class="d-block font-15 text-dark font-weight-500">File Size</span>
                                    </div>
                                </div>
                                <div>
                                    <span class="d-block display-4 text-dark mb-5 counter-anim" id="count-filesize"></span>
                                    <small class="d-block" id="format-size"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="text-center">
                        <h6 class="font-weight-bold">Document Upload</h6>
                        <span>Last 30 days</span>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <div id="e_chart_1" class="echart" style="height:190px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="card card-sm pb-3">
                <div class="card-header" style="padding: 10px;">
                    <h5>Data on Project</h5>
                </div>
                <div class="card-body" id="data-project" style="max-height: 460px; overflow-y: auto; overflow-x: hidden; padding-top: 0;">
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card card-sm">
                <div class="card-header" style="padding: 10px;">
                    <h5>Top 8 Project Based On</h5>
                </div>
                <div class="card-body" id="data-top">
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<!-- EChartJS JavaScript -->
<script src="<?= base_url() ?>vendors/echarts/dist/echarts-en.min.js"></script>
<script src="<?= base_url() ?>dist/js/barcharts-data.js"></script>
<!-- Filter Dashboard -->
<script>
    let currentRuasId = 0;
    document.addEventListener('DOMContentLoaded', function() {
        filterDashboard = document.getElementById('filter-dashboard');

        filterDashboard.addEventListener('change', function() {
            const value = this.value
            currentRuasId = value;
            console.log("📊 Filter changed, ruasId =", value);
            loadFilter(value);
            echartsConfig(value);
        })

        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        async function loadFilter(id) {
            const countRuas = document.getElementById('count-ruas')
            const countDocument = document.getElementById('count-document')
            const countSize = document.getElementById('count-filesize')
            const formatSize = document.getElementById('format-size')


            try {
                const response = await fetch(`/beranda/getFilter/${id}`)

                const data = await response.json()

                let splitData = data.countFilesize
                let splitNumber = splitData.split(' ')[0]
                let splitFormat = splitData.split(' ')[1]

                countRuas.textContent = data.countRuas ?? 0;
                countDocument.textContent = formatNumber(data.countDocument ?? 0);
                countSize.textContent = parseInt(splitNumber) ?? 0
                formatSize.textContent = splitFormat



            } catch (error) {
                console.error('Error fetching criteria:', error);
            }

        }

        loadFilter(currentRuasId)
        echartsConfig(currentRuasId);

        // 🚀 Load accordion dan top projects secara parallel
        loadDashboardData();
    })

    // 🚀 Parallel loading untuk data-project dan data-top
    async function loadDashboardData() {
        try {
            // Show loading skeleton
            document.getElementById('data-project').innerHTML = '<div class="text-center p-3"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...</div>';
            document.getElementById('data-top').innerHTML = '<div class="text-center p-3"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...</div>';

            // Fetch both in parallel
            const [accordionResponse, topResponse] = await Promise.all([
                fetch(`/beranda/loadAccordion`),
                fetch(`/beranda/loadTopProjects`)
            ]);

            const accordionHtml = await accordionResponse.text();
            const topHtml = await topResponse.text();

            document.getElementById('data-project').innerHTML = accordionHtml;
            document.getElementById('data-top').innerHTML = topHtml;
        } catch (err) {
            console.error('Dashboard data load error:', err);
            document.getElementById('data-project').innerHTML = '<div class="alert alert-danger">Failed to load</div>';
            document.getElementById('data-top').innerHTML = '<div class="alert alert-danger">Failed to load</div>';
        }
    }
</script>
<?= $this->endSection(); ?>