<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>

</head>

<?= $this->include('layout/backend/body') ?>

<div class="bg-light-subtle min-vh-100 py-5">
    <div class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <div class="mb-5">
                            <a href="index" class="d-block auth-logo">
                                <img src="public/assets/images/favicon.ico" alt="" height="28"> <span class="logo-txt">TU Surat Bupati</span>
                            </a>
                        </div>

                        <div class="maintenance-cog-icon text-primary pt-4">
                            <i class="mdi mdi-shield-account display-3"></i>
                            <!-- <i class="mdi mdi-cog spin-left display-4 cog-icon"></i> -->
                        </div>
                        <h3 class="mt-4">Anda sudah login admin</h3>
                        <p>Mohon pilih halaman yang dituju</p>

                        <div class="mt-5">
                            <div class="row">
                                <div class="col-xl-6 col-sm-6">
                                    <div class="card">
                                        <div class="card-body overflow-hidden position-relative">
                                            <div>
                                                <i class="mdi mdi-earth widget-box-1-icon text-primary"></i>
                                            </div>
                                            <a href="<?= base_url('/'); ?>" type="button" class="btn btn-primary mt-2 me-2 waves-effect waves-light">Beranda
                                            </a>
                                            <!-- <h5 class="mt-3">Where does it come from?</h5> -->
                                            <p class="mt-3 text-muted mb-0">Halaman informasi dan konten <br>yang bisa di akses oleh publik dan masyarakat</p>
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                    <!-- end card -->
                                </div>
                                <div class="col-xl-6 col-sm-6">
                                    <div class="card">
                                        <div class="card-body overflow-hidden position-relative">
                                            <div>
                                                <i class="mdi mdi-account widget-box-1-icon text-primary"></i>
                                            </div>
                                            <?php
                                            if (session('level') == 1 || session('level') == 3) { ?>
                                                <a href="<?php echo base_url('admin') ?> " type="button" class="btn btn-success mt-2 waves-effect waves-light">Admin</a>
                                            <?php } else { ?>
                                                <a href="<?php echo base_url('opd') ?> " type="button" class="btn btn-success mt-2 waves-effect waves-light">Admin</a>
                                            <?php } ?>
                                            <!-- <h5 class="mt-3">Where does it come from?</h5> -->
                                            <p class="mt-3 text-muted mb-0">Halaman admin untuk mengatur dan mengedit konten <br> sehingga tampil di halaman public</p>
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                    <!-- end card -->
                                </div>
                                <!-- <div class="col-md-6">
                                    <div class="mt-4 maintenance-box">
                                        <div class="p-4">
                                            <div class="avatar-md mx-auto">
                                                <span class="avatar-title  bg-primary-subtle rounded-circle">
                                                    <i class="mdi mdi-earth font-size-24 text-primary"></i>
                                                </span>
                                            </div>

                                            <h5 class="font-size-15 text-uppercase mt-4">Beranda</h5>
                                            <p class="text-muted mb-0">Halaman informasi dan konten <br>yang bisa di akses oleh publik dan masyarakat</p>
                                        </div>
                                    </div>
                                </div> -->
                                <!-- <div class="col-md-6">
                                    <div class="mt-4 maintenance-box">
                                        <div class="p-4">
                                            <div class="avatar-md mx-auto">
                                                <span class="avatar-title  bg-primary-subtle rounded-circle">
                                                    <i class="mdi mdi-account font-size-24 text-primary"></i>
                                                </span>
                                            </div>
                                            <h5 class="font-size-15 text-uppercase mt-4">
                                                Admin</h5>
                                            <p class="text-muted mb-0">Halaman admin untuk mengatur dan mengedit konten <br> sehingga tampil di halaman public</p>
                                        </div>
                                    </div>
                                </div> -->

                            </div>
                            <!-- end row -->
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
</div>

</body>

</html>