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
    <title>Login</title>
    <meta name="description" content="A responsive bootstrap 4 admin dashboard template by hencework" />

    <!-- Favicon -->
    <link rel="icon" href="<?= base_url(); ?>/img/icon.png" sizes="18x18" type="image/png">

    <!-- Toggles CSS -->
    <link href="<?= base_url() ?>vendors/jquery-toggles/css/toggles.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url() ?>vendors/jquery-toggles/css/themes/toggles-light.css" rel="stylesheet" type="text/css">

    <!-- Custom CSS -->
    <link href="<?= base_url() ?>dist/css/style.css" rel="stylesheet" type="text/css">
</head>

<body>
    <!-- HK Wrapper -->
    <div class="hk-wrapper">

        <!-- Main Content -->
        <div class="hk-pg-wrapper hk-auth-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12 pa-0">
                        <div class="auth-form-wrap pt-xl-0 pt-70">
                            <div class="auth-form w-xl-30 w-lg-55 w-sm-75 w-100">
                                <a class="auth-brand text-center d-block mb-10" href="#">
                                    <img class="brand-img img-fluid"
                                        src="<?= base_url(); ?>/img/logo-ft.png"
                                        alt="brand">
                                </a>
                                <form method="post" action="<?= base_url('login') ?>">
                                    <h6 class="mb-4 fw-light text-center">Archive files are not only stored, but also accessed</h6>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Username" type="text" name="username" value="<?= old('username') ?>">
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input class="form-control" placeholder="Password" type="password" id="password" name="password">
                                            <span class="input-group-text" id="toggle-password">
                                                <span class="feather-icon">
                                                    <i data-feather="eye-off"></i>
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary btn-block" type="submit">Login</button>
                                    <p class="mt-3 text-center text-muted">Having trouble logging in? Contact IT Support FasTrack</p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Main Content -->

    </div>
    <!-- /HK Wrapper -->

    <!-- JavaScript -->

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

    <!-- Init JavaScript -->
    <script src="<?= base_url() ?>dist/js/init.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        if (<?= session()->has('error') ? 'true' : 'false' ?>) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?= session('error') ?>',
            });
        } else if (<?= session()->has('success') ? 'true' : 'false' ?>) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '<?= session('success') ?>',
            });
        } else if (<?= session()->has('warning') ? 'true' : 'false' ?>) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: '<?= session('warning') ?>',
            });
        }
    </script>

    <script>
        document.getElementById('toggle-password').addEventListener('click', function(e) {
            const passwordInput = document.getElementById('password');
            const iconContainer = document.getElementsByClassName('feather-icon')[0];

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                iconContainer.innerHTML = '<i data-feather="eye"></i>';
            } else {
                passwordInput.type = 'password';
                iconContainer.innerHTML = '<i data-feather="eye-off"></i>';
            }
            feather.replace();
        });
    </script>
</body>

</html>