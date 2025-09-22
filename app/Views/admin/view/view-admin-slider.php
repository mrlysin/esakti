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
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="mb-4">
                                            <div class="mb-4">
                                                <a href="<?= base_url('/form-slider'); ?>"
                                                    class="btn btn-primary waves-effect waves-light"><i
                                                        class="bx bx-plus me-1"></i> Tambah Slider</a>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                                <!-- end row -->

                                <div class="table-responsive">
                                    <table class="table align-middle datatable dt-responsive table-check nowrap"
                                        style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;">
                                        <thead>
                                            <tr class="bg-transparent">
                                                <th>No</th>
                                                <th>Gambar</th>
                                                <th>Judul</th>
                                                <th>Keterangan</th>
                                                <th>Status</th>
                                                <th style="width: 200px;">Action</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1;
                                            foreach ($konten as $slider) { ?>
                                                <tr>

                                                    <td>
                                                        <p><?php echo $no++ ?></p>
                                                    </td>
                                                    <td>
                                                        <div class="col-md-6">
                                                            <img class="rounded me-2" alt="200x200" width="100"
                                                                src="<?php echo base_url('public/uploads/sliders/' . $slider['gambar']) ?>"
                                                                data-holder-rendered="true">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php echo $slider['nama'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $slider['keterangan'] ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($slider['status'] == 'Publish') {
                                                            echo '<div class="badge badge-soft-success font-size-12">' . $slider['status'] . '</div>';
                                                        } else {
                                                            echo '<div class="badge badge-soft-warning font-size-12">' . $slider['status'] . '</div>';
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <a href="<?php echo base_url('form-slider-edit/' . encrypt($slider['id'])) ?>"
                                                                class="btn btn-success waves-effect btn-label waves-light">
                                                                <i class="bx bx-pencil label-icon"></i> Edit
                                                            </a>
                                                            <button
                                                                url="<?= base_url('/slider/delete/' . encrypt($slider['id'])); ?>"
                                                                type="button"
                                                                class="hapus btn btn-danger waves-effect btn-label waves-light"><i
                                                                    class="bx bx-trash label-icon"></i> Hapus</button>

                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                </div>
                                <!-- end table responsive -->
                            </div>
                            <!-- end card body -->
                        </div>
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