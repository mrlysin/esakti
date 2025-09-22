<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>

</head>

<?= $this->include('layout/backend/body') ?>
<div class="auth-page">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-xxl-3 col-lg-4 col-md-5">
                <div class="auth-full-page-content d-flex p-sm-5 p-4">
                    <div class="w-100">
                        <div class="d-flex flex-column h-100">
                            <div class="mb-4 mb-md-5 text-center">
                                <a href="index" class="d-block auth-logo">
                                    <img src="public/assets/images/favicon.ico" alt="" height="28"> <span class="logo-txt">TU Penerimaan Surat</span>
                                </a>
                            </div>
                            <div class="auth-content my-auto">
                                <div class="text-center">
                                    <h5 class="mb-0">Selamat Datang</h5>
                                    <p class="text-muted mt-2">Di halaman login admin</p>
                                    <div id="info"></div>
                                </div>
                                <form class="mt-4 pt-2" id="loginform" action="index">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" name="username" id="username" placeholder="Enter username">
                                    </div>
                                    <div class="mb-4">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-grow-1">
                                                <label class="form-label">Password</label>
                                            </div>

                                        </div>

                                        <div class="input-group auth-pass-inputgroup">
                                            <input name="password" type="password" class="form-control" placeholder="Enter password" aria-label="Password" aria-describedby="password-addon">
                                            <button class="btn btn-light shadow-none ms-0" type="button" id="password-addon"><i class="mdi mdi-eye-outline"></i></button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <!-- <a href="<?= base_url('admin'); ?>" class="btn btn-primary w-100 waves-effect waves-light">
                                            Log In
                                        </a> -->
                                        <button type="submit" class="login btn btn-danger w-100 waves-effect waves-light">
                                            Log In
                                        </button>
                                        <button style="display:none;" type="button" disabled class="loding btn btn-primary w-100 waves-effect waves-light">
                                            <i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i>
                                            Loading...
                                        </button>
                                    </div>
                                </form>

                                <!-- <div class="mt-5 text-center">
                                    <p class="text-muted mb-0">Kembali ke <a href="<?= base_url('/'); ?>" class="text-primary fw-semibold"> Beranda </a> </p>
                                </div> -->


                            </div>
                            <div class="mt-4 mt-md-5 text-center">
                                <p class="mb-0">©
                                    <script>
                                        document.write(new Date().getFullYear())
                                    </script> Kabupaten Kendal<br> by Themesbrand
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end auth full page content -->
            </div>
            <!-- end col -->
            <div class="col-xxl-9 col-lg-8 col-md-7">
                <div class="auth-bg pt-md-5 p-4 d-flex">


                </div>
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div>
    <!-- end container fluid -->
</div>


<?= $this->include('layout/backend/vendor-scripts') ?>
<!-- password addon init -->
<script src="public/backend/assets/js/pages/pass-addon.init.js"></script>
<script>
    $("form#loginform").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('auth') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loding").show();
                $(".login").hide();
            },
            success: function(data) {
                // alert(data['notif'])
                if (data['status'] == 200) {
                    // alert(data['telo'])
                    $('#info').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                    setTimeout(function() {
                        window.location.href = data['url'];
                    }, 1500);
                } else {
                    $(".loding").hide();
                    $(".login").show();
                    $('#info').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                }
            }
        });
    });
</script>
</body>

</html>