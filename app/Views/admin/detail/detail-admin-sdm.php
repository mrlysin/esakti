<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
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
                                <div class="invoice-title">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="mb-4">
                                                <h5>
                                                    <?php echo $konten['judul'] . "<br/>"; ?>
                                                </h5>

                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            Status:
                                            <b class="text-primary">
                                                <?php echo $konten['status']; ?>
                                            </b>
                                        </div>
                                    </div>


                                    <p class="mb-1">
                                        <?php echo $konten['uraian']; ?>
                                    </p>

                                    <hr class="my-4">
                                    <p class="mb-1"><i class="mdi mdi-animation-outline align-middle me-1"></i>
                                        <?php echo $konten['kategori'] . "<br/>"; ?>
                                    </p>
                                    <p><i class="mdi mdi-account-circle align-middle me-1"></i>
                                        <?php echo $konten['user'] . ', ' . Tgl_Indo($konten['tanggal']) . "<br/>"; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 ">
                        <div class="row">
                            <div class="card">
                                <div class="card-body">
                                    <a style="width: 32%;" href="<?= base_url('/form-sdm'); ?>"
                                        class="btn btn-primary btn-sm waves-effect waves-light"><i
                                            class="bx bx-plus me-1"></i>
                                        Tambah</a>
                                    <a style="width: 32%;"
                                        href="<?= base_url('form-sdm-edit/' . encrypt($konten['id'])); ?>"
                                        class="btn btn-success btn-sm waves-effect waves-light">
                                        <i class="bx bx-pencil label-icon"></i> Edit
                                    </a>
                                    <button style="width: 32%;" class="btn btn-danger btn-sm waves-effect waves-light"
                                        url="<?= base_url('sdm/delete/' . encrypt($konten['id'])); ?>" type="button"
                                        id="hapus">
                                        <i class="bx bx-trash me-1"></i> Hapus
                                    </button>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="">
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
                <!-- end row -->
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->


        <?= $this->include('layout/backend/footer') ?>
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

<script src="public/backend/assets/js/app.js"></script>

</body>

</html>