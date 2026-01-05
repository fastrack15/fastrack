<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<!-- Data Table CSS -->
<link href="<?= base_url('vendors/datatables.net-dt/css/jquery.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('vendors/datatables.net-responsive-dt/css/responsive.dataTables.min.css') ?>" rel="stylesheet" type="text/css" />
<?= $this->endSection(); ?>

<?= $this->section('content') ?>
<div class="col-sm-12">
    <div class="card">
        <div class="card-header bg-secondary">
            <div class="d-flex justify-content-between">
                <h4 class="text-uppercase font-weight-bold text-white">Restore Document</h4>
                <form action="<?= base_url('beranda/document/delete-all') ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-danger"
                        data-title="Hapus Semua Dokumen?"
                        data-text="Semua dokumen akan dihapus secara permanen dan tidak bisa dikembalikan."
                        data-confirm="Ya, hapus semua!"
                        id="delete-all" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Delete All">
                        Delete All
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-inv alert-inv-success alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-check-circle"></i></span> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php elseif (session()->getFlashdata('error')): ?>
                <div class="alert alert-inv alert-inv-danger alert-wth-icon alert-dismissible fade show" role="alert">
                    <span class="alert-icon-wrap"><i class="zmdi zmdi-close-circle"></i></span> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="table-wrap">
                <table id="datable_1" class="table table-hover display pb-30 text-center table-bordered">
                    <thead>
                        <tr class="h6">
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <td>
                                    <h6><?= $document['filename'] ?></h6>
                                </td>
                                <td>
                                    <form action="<?= base_url('beranda/restore-data/' . $document['id']) ?>" method="post" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_id" value="<?= $document['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-secondary" style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-toggle="tooltip" data-placement="top" title="Restore">
                                            <i data-feather="rotate-ccw"></i>
                                        </button>
                                    </form>
                                    <form action="<?= base_url('beranda/document/delete-permanently/' . $document['id']) ?>"
                                        method="post" class="delete-form" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_id" value="<?= $document['id'] ?>">
                                        <button type="button" class="btn btn-sm btn-secondary btn-delete"
                                            data-title="Hapus Permanen?"
                                            data-text="Dokumen ini akan dihapus secara permanen dan tidak bisa dikembalikan."
                                            data-confirm="Ya, hapus!"
                                            style="box-shadow: 0 2px 4px rgba(0,0,0,0.2);"
                                            data-toggle="tooltip" data-placement="top" title="Delete Document Permanently">
                                            <i data-feather="trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection(); ?>

<?= $this->section('scripts') ?>
<!-- Data Table JavaScript -->
<script src="<?= base_url() ?>vendors/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
<script src="<?= base_url() ?>vendors/jszip/dist/jszip.min.js"></script>
<script src="<?= base_url() ?>vendors/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>vendors/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= base_url() ?>dist/js/dataTables-data.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function confirmAction({
            title,
            text,
            confirmText
        }, onConfirm) {
            Swal.fire({
                title: title || 'Apakah Anda yakin?',
                text: text || 'Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: confirmText || 'Ya, lanjutkan!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-3',
                    confirmButton: 'px-3 py-2',
                    cancelButton: 'px-3 py-2'
                }
            }).then(result => {
                if (result.isConfirmed && typeof onConfirm === 'function') {
                    onConfirm();
                }
            });
        }

        // Tombol delete per dokumen
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                const form = btn.closest('form');

                confirmAction({
                    title: btn.dataset.title,
                    text: btn.dataset.text,
                    confirmText: btn.dataset.confirm
                }, () => form.submit());
            });
        });

        // Tombol delete all
        const btnDeleteAll = document.getElementById('delete-all');
        if (btnDeleteAll) {
            btnDeleteAll.addEventListener('click', e => {
                e.preventDefault();
                const form = btnDeleteAll.closest('form');

                confirmAction({
                    title: btnDeleteAll.dataset.title,
                    text: btnDeleteAll.dataset.text,
                    confirmText: btnDeleteAll.dataset.confirm
                }, () => form.submit());
            });
        }
    });
</script>

<?= $this->endSection(); ?>