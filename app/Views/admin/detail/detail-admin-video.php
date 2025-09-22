<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?php echo base_url('public/backend/assets/croper/cropper.css') ?>" rel="stylesheet" />

</head>

<?= $this->include('layout/backend/body') ?>

<!-- Begin page -->
<div id="layout-wrapper">

    <?= $this->include('layout/backend/menu') ?>

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <?= $page_title ?>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="">

                                    <div class="text-center mb-3">
                                        <h4>
                                            <?php echo $konten['nama'] ?>
                                        </h4>
                                    </div>
                                    <div class="mb-4 text-center">
                                        <?php echo $konten['video'] ?>
                                    </div>
                                    <div class="text-center">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div>
                                                    <h6 class="mb-2">Menu</h6>
                                                    <p class="text-muted font-size-15">
                                                        <?php echo $konten['status'] ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="mt-4 mt-sm-0">
                                                    <h6 class="mb-2">Date</h6>
                                                    <p class="text-muted font-size-15">
                                                        <?php echo Tgl_Indo($konten['tanggal']) ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="mt-4 mt-sm-0">
                                                    <p class="text-muted mb-2">Post by</p>
                                                    <h5 class="font-size-15">
                                                        <?php echo $konten['user'] ?>
                                                    </h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>

                                    <div class="mt-4">
                                        <?php echo $konten['keterangan'] ?>
                                    </div>

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->

                    <div class="col-lg-4 ">
                        <div class="row">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <a href="<?= base_url('/form-video'); ?>" class="btn btn-primary" style="width: 32%;"><i class="bx bx-plus me-1"></i>Tambah</a>
                                        <a href="<?= base_url('/form-video-edit/' . encrypt($konten['id'])); ?>" class="btn btn-success" style="width: 32%;"><i class="bx bx-edit me-1"></i>Edit</a>
                                        <button class="btn btn-danger" url="<?= base_url('/galeri/deletevideo/' . encrypt($konten['id'])); ?>" type="button" class="btn btn-primary btn-sm waves-effect waves-light" id="hapus" style="width: 32%;"><i class="bx bx-trash me-1"></i>Hapus</button>
                                    </div>


                                    <div class="search-box">
                                        <h5 class="mb-3">Cari Album</h5>
                                        <div class="position-relative px-2">
                                            <form method='get' action="<?php echo base_url('view-admin-berita') ?>" id="searchForm">
                                                <input type="text" name='search' class="form-control rounded bg-light border-light" placeholder="Search...">
                                                <i class="mdi mdi-magnify search-icon"></i>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <h5 class="mb-3">Dilihat</h5>
                                        <ul class="list-unstyled fw-medium px-2">
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body pb-3 d-block border-bottom">
                                                    Hari ini
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill ms-1 float-end font-size-12">
                                                        <?php echo $viewer->day; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body py-3 d-block border-bottom">
                                                    Bulan ini
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->month; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body py-3 d-block border-bottom">
                                                    Tahun ini
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->year; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body py-3 d-block border-bottom">
                                                    Total
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->total; ?>
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div> <!-- end card -->
                        </div>
                    </div>

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->


            <?= $this->include('layout/backend/footer') ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <?= $this->include('layout/backend/right-sidebar') ?>

    <?= $this->include('layout/backend/vendor-scripts') ?>

    </body>

    </html>