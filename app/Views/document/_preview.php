<?php
$d = $document;
?>

<?php if ($d['filetype'] === 'xls' || $d['filetype'] === 'xlsx'): ?>

    <style>
        /* Agar tabel Jspreadsheet tidak melewati modal */
        #excelContainer {
            max-height: 70vh;
            overflow: hidden;
        }

        #jspreadWrapper {
            width: 100%;
            height: 65vh;
            overflow: auto;
            /* scroll hanya di area excel */
            border: 1px solid #ccc;
        }
    </style>

    <div id="excelContainer" data-url="<?= base_url($path) ?>">
        <div class="text-center p-5">
            <div class="spinner-border"></div>
            <p class="mt-2">Loading Excel…</p>
        </div>
    </div>

    <script>
        (async function() {
            const container = document.getElementById("excelContainer");
            const url = container.dataset.url;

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
                    defval: "",
                    blankrows: false
                });

                // Batas aman agar modal tidak freeze
                const MAX_ROWS = 300;
                const MAX_COLS = 50;

                aoa = aoa.slice(0, MAX_ROWS).map(r => r.slice(0, MAX_COLS));

                // Buat container Jspreadsheet
                container.innerHTML = `
            <div id="jspreadWrapper">
                <div id="jspread"></div>
            </div>
        `;

                // Inisialisasi Jspreadsheet
                const sheet = jspreadsheet(document.getElementById('jspread'), {
                    data: aoa,
                    tableOverflow: true,
                    tableHeight: "100%", // agar menyesuaikan wrapper
                    readOnly: true,
                    editable: false,
                    freezeColumns: 0,
                    wordWrap: false,
                });

                // Auto resize kolom
                function autoResizeColumns(aoa, sheet) {
                    aoa[0].forEach((_, colIndex) => {
                        let maxLen = 10;
                        aoa.forEach(row => {
                            const val = row[colIndex] ? row[colIndex].toString() : "";
                            if (val.length > maxLen) maxLen = val.length;
                        });
                        const width = Math.min(maxLen * 9, 300);
                        sheet.setWidth(colIndex, width);
                    });
                }

                autoResizeColumns(aoa, sheet);

                // Info jika terpotong
                if (aoa.length >= MAX_ROWS) {
                    container.insertAdjacentHTML(
                        "beforeend",
                        `<div class="alert alert-info mt-2" style="font-size:0.8rem;">
                    ⚠️ Preview dibatasi hingga ${MAX_ROWS} baris untuk performa.
                </div>`
                    );
                }

            } catch (err) {
                console.error(err);
                container.innerHTML = '<p class="text-danger">Gagal memuat Excel.</p>';
            }
        })();
    </script>

<?php else: ?>

    <div class="embed-responsive embed-responsive-16by9">
        <?php if ($d['filetype'] === 'mp4'): ?>
            <video class="embed-responsive-item" controls>
                <source src="<?= base_url($path) ?>" type="video/mp4">
            </video>

        <?php elseif (in_array($d['filetype'], ['jpg', 'jpeg', 'png'])): ?>
            <img src="<?= base_url($path) ?>" class="img-fluid">

        <?php elseif ($d['filetype'] === 'pdf'): ?>
            <embed src="<?= base_url($path) ?>" type="application/pdf" width="100%" height="600px">
        <?php endif; ?>
    </div>

<?php endif; ?>