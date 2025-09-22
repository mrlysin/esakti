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
                                                <b class="text-primary"><?php echo $konten['status']; ?></b>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div class="mb-4">
                                                <a href="<?= base_url('form-ppid-edit/' . encrypt($konten['id'])); ?>" class="btn btn-info btn-sm waves-effect waves-light">
                                                    <i class="bx bx-pencil label-icon"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm waves-effect waves-light" url="<?= base_url('ppid/delete/' . encrypt($konten['id'])); ?>" type="button" id="hapus">
                                                    <i class="bx bx-trash me-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>


                                    <p class="mb-1"><?php echo $konten['keterangan'] . "<br/>"; ?></p>
                                    <p class="mb-1"><i class="mdi mdi-animation-outline align-middle me-1"></i> <?php echo $konten['kategori'] . "<br/>"; ?></p>
                                    <p><i class="mdi mdi-account-circle align-middle me-1"></i> <?php echo $konten['user'] . "<br/>"; ?></p>
                                </div>
                                <hr class="my-4">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div>
                                            <div>
                                                <h5 class="font-size-15">Dokumen:</h5>
                                                <p class="mb-1"><?php echo $konten['tahun'] . "<br/>"; ?></p>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div>
                                            <div>
                                                <h5 class="font-size-15">Tanggal:</h5>
                                                <p><?php echo Tgl_Indo($konten['tanggal']) . "<br/>"; ?></p>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="py-2 mt-3">
                                    <h5 class="font-size-15">File Dokumen</h5>
                                </div>
                                <div class="p-4 border rounded">
                                    <div class="table-responsive">
                                        <table class="table table-nowrap align-middle mb-0">
                                            <div class="d-print-none">
                                                <div class="float-end">
                                                    <a href="<?php echo base_url('/view-ppid-file/' . encrypt($konten['id'])) ?>" class="btn btn-success waves-effect waves-light me-1"><i class="fa fa-download"></i></a>
                                                    <!-- <a href="#" class="btn btn-primary w-md waves-effect waves-light">Preview</a> -->
                                                    <a>
                                                        <!-- Extra Large modal button -->
                                                        <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-xl">Preview</button>

                                                        <!--  Extra Large modal example -->
                                                        <div class="modal fade bs-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-xl">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="myExtraLargeModalLabel">Preview Dokumen</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <iframe src="<?php echo base_url('public/uploads/files/' . $konten['file']); ?>" frameborder="0" width="100%" height="800"></iframe>
                                                                    </div>
                                                                </div><!-- /.modal-content -->
                                                            </div><!-- /.modal-dialog -->
                                                        </div><!-- /.modal -->
                                                    </a>
                                                </div>
                                            </div>

                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 ">
                        <div class="row">
                            <div class="card">
                                <div class="card-body">
                                    <div class="">
                                        <h5 class="mb-3">Dilihat</h5>
                                        <ul class="list-unstyled fw-medium px-2">
                                            <li>
                                                <a href="javascript: void(0);" class="text-body pb-3 d-block border-bottom">
                                                    Hari ini
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill ms-1 float-end font-size-12">
                                                        <?php echo $viewer->day; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);" class="text-body py-3 d-block border-bottom">
                                                    Bulan ini
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->month; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);" class="text-body py-3 d-block border-bottom">
                                                    Tahun ini
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->year; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);" class="text-body py-3 d-block border-bottom">
                                                    Total
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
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