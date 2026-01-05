<!DOCTYPE html>
<!-- 
Template Name: Griffin - Responsive Bootstrap 4 Admin Dashboard Template
Author: Hencework
Support: support@hencework.com

License: You must have a valid license purchased only from templatemonster to legally use the template for your project.
-->
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<title>Fastrack</title>
	<meta name="description" content="A responsive bootstrap 4 admin dashboard template by hencework" />

	<!-- Favicon -->
	<link rel="icon" href="<?= base_url(); ?>/img/icon.png" sizes="18x18" type="image/png">

	<!-- vector map CSS -->
	<link href="<?= base_url() ?>vendors/vectormap/jquery-jvectormap-2.0.3.css" rel="stylesheet" type="text/css" />

	<!-- Toggles CSS -->
	<link href="<?= base_url() ?>vendors/jquery-toggles/css/toggles.css" rel="stylesheet" type="text/css">
	<link href="<?= base_url() ?>vendors/jquery-toggles/css/themes/toggles-light.css" rel="stylesheet" type="text/css">

	<?= $this->renderSection('styles') ?>

	<!-- Custom CSS -->
	<link href="<?= base_url() ?>dist/css/style.css" rel="stylesheet" type="text/css">

</head>

<body>
	<!-- HK Wrapper -->
	<div class="hk-wrapper hk-alt-nav">

		<!-- Top Navbar -->
		<nav class="navbar navbar-expand-xl navbar-light fixed-top hk-navbar hk-navbar-alt">
			<a class="navbar-toggle-btn nav-link-hover navbar-toggler" href="javascript:void(0);" data-toggle="collapse" data-target="#navbarCollapseAlt" aria-controls="navbarCollapseAlt" aria-expanded="false" aria-label="Toggle navigation"><span class="feather-icon"><i data-feather="menu"></i></span></a>
			<a class="navbar-brand" href="<?= base_url('beranda/document') ?>">
				<img class="brand-img d-inline-block align-top" src="<?= base_url(); ?>img/logo-ft.png" alt="brand" width="150" />
			</a>
			<div class="collapse navbar-collapse" id="navbarCollapseAlt">
				<ul class="navbar-nav">
					<!-- <li class="nav-item">
						<a class="nav-link font-weight-bold <?= (uri_string() === 'beranda') ? 'active' : ''; ?>" href="<?= base_url('beranda') ?>">Dashboard</a>
					</li> -->
					<li class="nav-item dropdown show-on-hover">
						<a class="nav-link dropdown-toggle font-weight-bold" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							Document Management
						</a>
						<div class="dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
							<a class="dropdown-item" href="<?= base_url('beranda') ?>">Summary</a>
							<a class="dropdown-item" href="<?= base_url('beranda/document') ?>">Database</a>
							<a class="dropdown-item" href="<?= base_url('beranda/terms') ?>">Terms</a>
						</div>
					</li>
					<li class="nav-item dropdown show-on-hover">
						<a class="nav-link dropdown-toggle font-weight-bold" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							Project Monitoring
						</a>
						<div class="dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
							<a class="dropdown-item" href="<?= base_url('beranda/map') ?>">Progress</a>
							<a class="dropdown-item" href="<?= base_url('beranda/document') ?>">Performa</a>
						</div>
					</li>
					<?php if ($currentUser['role'] === 'admin'): ?>
						<li class="nav-item dropdown show-on-hover">
							<a class="nav-link dropdown-toggle font-weight-bold" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								Admin
							</a>
							<div class="dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
								<a class="dropdown-item" href="<?= base_url('beranda/user') ?>">User</a>
								<a class="dropdown-item" href="<?= base_url('beranda/ruas') ?>">Place</a>
								<a class="dropdown-item" href="<?= base_url('beranda/category') ?>">Category</a>
								<a class="dropdown-item" href="<?= base_url('beranda/criteria') ?>">Criteria</a>
								<a class="dropdown-item" href="<?= base_url('beranda/restore') ?>">Restore</a>
								<a class="dropdown-item" id="btnGenerate" style="cursor: pointer;">Generate Links</a>
							</div>
						</li>
					<?php endif; ?>
					<!-- <li class="nav-item">
						<a class="nav-link font-weight-bold <?= (uri_string() === 'beranda/document') ? 'active' : ''; ?>" href="<?= base_url('beranda/document') ?>">Document</a>
					</li>
					<li class="nav-item">
						<a class="nav-link font-weight-bold <?= (uri_string() === 'beranda/terms') ? 'active' : ''; ?>" href="<?= base_url('beranda/terms') ?>">Terms</a>
					</li>
					<li class="nav-item">
						<a class="nav-link font-weight-bold <?= (uri_string() === 'beranda/map') ? 'active' : ''; ?>" href="<?= base_url('beranda/map') ?>">CCTV</a>
					</li> -->
				</ul>
			</div>
			<ul class="navbar-nav hk-navbar-content">
				<li class="nav-item dropdown dropdown-authentication">
					<a class="nav-link dropdown-toggle no-caret" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<div class="media">
							<div class="media-img-wrap">
								<div class="avatar">
									<img src="<?= base_url('dist/img/user.png') ?>" alt="user" class="avatar-img rounded-circle">
								</div>
							</div>
							<div class="media-body">
								<span><?= $currentUser['name'] ?><i class="zmdi zmdi-chevron-down"></i></span>
							</div>
						</div>
					</a>
					<div class="dropdown-menu dropdown-menu-right" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
						<a class="dropdown-item" href="<?= base_url('logout') ?>"><i class="dropdown-icon zmdi zmdi-power"></i><span>Log out</span></a>
					</div>
				</li>
			</ul>
		</nav>
		<!-- /Top Navbar -->

		<!-- Main Content -->
		<div class="hk-pg-wrapper">
			<!-- Container -->
			<div class="container-fluid mt-xl-30 mt-30">
				<!-- Row -->
				<div class="row">
					<?= $this->renderSection('content'); ?>
				</div>
				<!-- /Row -->
			</div>
			<!-- /Container -->

		</div>
		<!-- /Main Content -->

	</div>
	<!-- /HK Wrapper -->

	<!-- jQuery -->
	<script src="<?= base_url() ?>vendors/jquery/dist/jquery.min.js"></script>

	<!-- Bootstrap Core JavaScript -->
	<script src="<?= base_url() ?>vendors/popper.js/dist/umd/popper.min.js"></script>
	<script src="<?= base_url() ?>vendors/bootstrap/dist/js/bootstrap.min.js"></script>

	<!-- Slimscroll JavaScript -->
	<script src="<?= base_url() ?>dist/js/jquery.slimscroll.js"></script>

	<!-- Fancy Dropdown JS -->
	<script src="<?= base_url() ?>dist/js/dropdown-bootstrap-extended.js"></script>

	<!-- FeatherIcons JavaScript -->
	<script src="<?= base_url() ?>dist/js/feather.min.js"></script>

	<!-- Toggles JavaScript -->
	<script src="<?= base_url() ?>vendors/jquery-toggles/toggles.min.js"></script>
	<script src="<?= base_url() ?>dist/js/toggle-data.js"></script>

	<!-- Sparkline JavaScript -->
	<script src="<?= base_url() ?>vendors/jquery.sparkline/dist/jquery.sparkline.min.js"></script>

	<!-- Counter Animation JavaScript -->
	<script src="<?= base_url() ?>vendors/waypoints/lib/jquery.waypoints.min.js"></script>
	<script src="<?= base_url() ?>vendors/jquery.counterup/jquery.counterup.min.js"></script>

	<!-- Init JavaScript -->
	<script src="<?= base_url() ?>dist/js/init.js"></script>
	<script src="<?= base_url() ?>dist/js/ecStat.min.js"></script>
	<script src="<?= base_url() ?>dist/js/dashboard5-data.js"></script>

	<!-- SweetAlert2 -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<script>
		$("#btnGenerate").on("click", function() {

			Swal.fire({
				title: "Generate Ulang Semua Link?",
				text: "Semua link eksternal akan diganti dengan kode baru!",
				icon: "warning",
				showCancelButton: true,
				confirmButtonText: "Ya, generate!",
				cancelButtonText: "Batal",
				reverseButtons: true
			}).then((result) => {

				if (result.isConfirmed) {

					// Tampilkan loading SweetAlert2
					Swal.fire({
						title: "Sedang memproses...",
						text: "Mohon tunggu beberapa saat.",
						allowOutsideClick: false,
						allowEscapeKey: false,
						didOpen: () => {
							Swal.showLoading();
						}
					});

					$.ajax({
						url: "<?= base_url('beranda/generate') ?>",
						method: "POST",
						dataType: "json",
						success: function(res) {

							Swal.fire({
								icon: "success",
								title: "Berhasil!",
								text: res.message,
								timer: 2000,
								showConfirmButton: false
							}).then(() => {
								location.reload();
							});
						},
						error: function() {

							Swal.fire({
								icon: "error",
								title: "Gagal!",
								text: "Terjadi error saat memproses.",
								timer: 2500,
								showConfirmButton: false
							}).then(() => {
								location.reload();
							});

						}
					});

				}
			});

		});
	</script>

	<?= $this->renderSection('scripts') ?>

</body>

</html>