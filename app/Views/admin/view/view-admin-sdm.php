<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <!-- flatpickr css -->
    <link href="<?php echo base_url('public/backend/assets/libs/flatpickr/flatpickr.min.css') ?>" rel="stylesheet"
        type="text/css">
    <!-- DataTables -->
    <link
        href="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>"
        rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link
        href="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>"
        rel="stylesheet" type="text/css" />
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
                    <div class="col-lg-12">
                        <div class="mb-4">
                            <a href="<?= base_url('/form-sdm'); ?>" class="btn btn-primary waves-effect waves-light"><i
                                    class="bx bx-plus me-1"></i> Tambah SDM</a>
                        </div>

                        <?php foreach ($konten as $kon) { ?>
                            <div class="card">
                                <div class="card-body">
                                    <!-- //REVIEW - Menu berita belum muncul -->

                                    <p class="text-muted mb-2">
                                        <?php echo Tgl_Indo($kon['tanggal']) . ''; ?>
                                    </p>
                                    <h5 class="">
                                        <a href="<?php echo base_url('/detail-admin-sdm/' . encrypt($kon['id'])) ?>"
                                            class="text-body">
                                            <?php echo short_string($kon['judul'], 4) ?>
                                        </a>
                                    </h5>
                                    <p class="mb-0 font-size-15">
                                        <?php echo short_string($kon['uraian'], 30) ?>
                                    </p>
                                    <p class="text-muted mt-2">
                                        <?php echo 'Status: <b class="text-primary">' . $kon['status'] . '</b>'; ?>
                                    </p>
                                    <p class="mb-2">
                                        <i class="mdi mdi-animation-outline align-middle me-1"></i>
                                        <?php echo $kon['kategori'] ?>
                                    </p>
                                    <div class="mt-3">
                                        <a href="<?= base_url('/detail-admin-sdm/' . encrypt($kon['id'])); ?>"
                                            class="align-middle font-size-15">Baca selengkapnya <i
                                                class="mdi mdi-chevron-right"></i></a>
                                    </div>
                                </div>
                                <!-- end card body -->
                            </div>
                        <?php } ?>

                        <!-- end card -->
                    </div>
                    <!-- end col -->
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

<!-- flatpickr js -->
<script src="<?php echo base_url('public/backend/assets/libs/flatpickr/flatpickr.min.js') ?>"></script>

<!-- Required datatable js -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script
    src="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>

<!-- Responsive examples -->
<script
    src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script
    src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>

<!-- init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/invoices-list.init.js') ?>"></script>
<script>
    $(".hapus").on("click", function (ev) {
        ev.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('url');
        Swal.fire({
            title: "Hapus",
            text: "Anda yakin ingin menghapus data ini?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#2ab57d",
            cancelButtonColor: "#fd625e",
            confirmButtonText: "Ya, hapus",
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    type: "DELETE",
                    url: urlToRedirect,
                    success: function (data) {
                        // alert(data['status'])
                        if (data['status'] == 200) {
                            Swal.fire('Hapus!', "Data berhasil di hapus", 'success').then(function () {
                                window.location = data['url'];
                            });
                        } else {
                            Swal.fire('Hapus!', 'Data gagal di hapus', 'error');
                        }

                    }
                });
            }
        });
    });
</script>

</body>

</html>