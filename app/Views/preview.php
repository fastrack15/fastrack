<!DOCTYPE html>
<!-- 
Template Name: Griffin - Responsive Bootstrap 4 Admin Dashboard Template
Author: Hencework
-->
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Preview | Fastrack</title>
    <meta name="description" content="A responsive bootstrap 4 admin dashboard template by hencework" />

    <!-- Favicon -->
    <link rel="icon" href="<?= base_url(); ?>/img/icon.png" sizes="18x18" type="image/png">

    <!-- Toggles CSS -->
    <link href="<?= base_url() ?>vendors/jquery-toggles/css/toggles.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url() ?>vendors/jquery-toggles/css/themes/toggles-light.css" rel="stylesheet" type="text/css">

    <!-- Jsuites CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.css" type="text/css" />

    <!-- Jspreadsheet CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4/dist/jspreadsheet.min.css" type="text/css" />

    <!-- Custom CSS -->
    <link href="<?= base_url() ?>dist/css/style.css" rel="stylesheet" type="text/css">

    <style>
    </style>
</head>

<body>
    <!-- HK Wrapper -->
    <div class="hk-wrapper hk-alt-nav">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-xl navbar-light fixed-top hk-navbar hk-navbar-alt">
            <div class="navbar-brand">
                <img class="brand-img" src="<?= base_url(); ?>img/logo-ft.png" width="150">
            </div>
        </nav>

        <!-- Main Content -->
        <div class="hk-pg-wrapper" style="padding: 57px 30px 0px;">
            <div class="container-fluid" style="padding:0;">

                <!-- Full Preview Area -->
                <div style="width:100%; height:100vh;">

                    <?php if (! isset($fileExists) || ! $fileExists): ?>

                        <div class="d-flex justify-content-center align-items-center h-100">
                            <p>File tidak ditemukan.</p>
                        </div>

                    <?php else: ?>

                        <?php if ($document['filetype'] === 'xls' || $document['filetype'] === 'xlsx'): ?>

                            <!-- AREA PREVIEW EXCEL -->
                            <div id="excelWrapper"
                                class="d-flex justify-content-center w-100"
                                style="height: calc(100vh - 80px); overflow:auto; border:1px solid #ddd;">
                                <div id="excelSheet"></div>
                            </div>

                        <?php elseif ($document['filetype'] === 'mp4'): ?>

                            <video controls style="width:100%; height:100%; object-fit:contain;">
                                <source src="<?= esc($fileUrl) ?>" type="video/mp4">
                            </video>

                        <?php elseif (in_array($document['filetype'], ['jpg', 'jpeg', 'png'])): ?>

                            <img src="<?= esc($fileUrl) ?>" style="width:100%; height:auto;">

                        <?php elseif ($document['filetype'] === 'pdf'): ?>

                            <embed src="<?= esc($fileUrl) ?>" type="application/pdf"
                                style="width:100%; height:100%; border:0;" />

                        <?php else: ?>

                            <div class="d-flex justify-content-center align-items-center h-100">
                                <p>Tipe file tidak didukung</p>
                            </div>

                        <?php endif ?>

                    <?php endif ?>

                </div>
            </div>
        </div>
        <!-- /Main Content -->

    </div>

    <!-- /HK Wrapper -->

    <!-- jQuery -->
    <script src="<?= base_url() ?>vendors/jquery/dist/jquery.min.js"></script>

    <!-- Bootstrap -->
    <script src="<?= base_url() ?>vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?= base_url() ?>vendors/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- Slimscroll -->
    <script src="<?= base_url() ?>dist/js/jquery.slimscroll.js"></script>

    <!-- Init JavaScript -->
    <script src="<?= base_url() ?>dist/js/init.js"></script>

    <!-- Jsuites JS -->
    <script src="https://cdn.jsdelivr.net/npm/jsuites/dist/jsuites.min.js"></script>

    <!-- Jspreadsheet JS -->
    <script src="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4/dist/index.min.js"></script>

    <!-- SheetJS -->
    <script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>

    <!-- FeatherIcons JavaScript -->
    <script src="<?= base_url() ?>dist/js/feather.min.js"></script>

    <!-- Fullscreen JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('btnMaximizePdf');
            const pdf = document.getElementById('pdfViewer');

            if (btn && pdf) {
                btn.addEventListener('click', function() {
                    if (pdf.requestFullscreen) {
                        pdf.requestFullscreen();
                    } else if (pdf.webkitRequestFullscreen) {
                        pdf.webkitRequestFullscreen();
                    } else if (pdf.msRequestFullscreen) {
                        pdf.msRequestFullscreen();
                    } else {
                        alert("Fullscreen tidak didukung di browser ini.");
                    }
                });
            }
        });
    </script>

    <!-- excel preview -->
    <script>
        (async () => {
            const url = "<?= esc($fileUrl) ?>";
            const container = document.getElementById("excelWrapper");

            try {
                const res = await fetch(url);
                const ab = await res.arrayBuffer();

                const wb = XLSX.read(new Uint8Array(ab), {
                    type: "array",
                    defval: ""
                });

                const sheetName = wb.SheetNames[0];
                const ws = wb.Sheets[sheetName];

                let aoa = XLSX.utils.sheet_to_json(ws, {
                    header: 1,
                    defval: ""
                });

                // Limit preview agar tidak lemot
                const MAX_ROWS = 300;
                const MAX_COLS = 50;
                aoa = aoa.slice(0, MAX_ROWS).map(r => r.slice(0, MAX_COLS));

                container.innerHTML = `<div id="excelSheet"></div>`;

                const sheet = jspreadsheet(document.getElementById('excelSheet'), {
                    data: aoa,
                    tableOverflow: true,
                    tableHeight: "100%",
                    readOnly: true,
                    wordWrap: false
                });

                // Auto Resize Columns
                function resizeCols() {
                    aoa[0].forEach((_, c) => {
                        let max = 10;
                        aoa.forEach(r => {
                            const v = r[c] ? r[c].toString() : "";
                            if (v.length > max) max = v.length;
                        });
                        sheet.setWidth(c, Math.min(max * 9, 300));
                    });
                }
                resizeCols();

            } catch (e) {
                console.error(e);
                container.innerHTML =
                    "<p class='text-danger text-center p-3'>Gagal memuat Excel</p>";
            }
        })();
    </script>

</body>

</html>