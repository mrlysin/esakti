<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <!-- flatpickr css -->
    <link href="<?php echo base_url('public/backend/assets/libs/flatpickr/flatpickr.min.css') ?>" rel="stylesheet" type="text/css">
    <!-- DataTables -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
    <?= $this->include('layout/backend/head-css') ?>
    <style>
        table {
            overflow-wrap: break-word;
        }

        .text-wrap {
            overflow-wrap: break-word;
            word-wrap: break-word;
        }
    </style>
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
                                                <a href="<?= base_url('/form-ppid'); ?>" class="btn btn-primary waves-effect waves-light"><i class="bx bx-plus me-1"></i> Tambah PPID</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end row -->
                                <div class="table-responsive">
                                    <table class="table align-middle datatable dt-responsive table-check nowrap" style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;">
                                        <thead>
                                            <tr class="bg-transparent">
                                                <th>No</th>
                                                <th style="width: 120px;">Judul</th>
                                                <th>Tahun</th>
                                                <th>Status</th>
                                                <th>Post</th>
                                                <th>Download</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $nom = 1;
                                            foreach ($konten as $ppid) { ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $nom++ ?>
                                                    </td>
                                                    <td><a href="javascript: void(0);" class="text-body fw-medium">
                                                            <?php echo $ppid['judul'] ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <?php echo $ppid['tahun'] ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($ppid['status'] == 'Publish') {
                                                            echo '<div class="badge badge-soft-success font-size-12">' . $ppid['status'] . '</div>';
                                                        } else {
                                                            echo '<div class="badge badge-soft-warning font-size-12">' . $ppid['status'] . '</div>';
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php echo Tgl_Indo($ppid['tanggal']) ?>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <a type="button" href="<?= base_url('/view-ppid-file/' . encrypt($ppid['id'])); ?>" class="btn btn-soft-light btn-sm w-xs waves-effect btn-label waves-light"><i class="bx bx-download label-icon"></i> Pdf</a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-link font-size-16 shadow-none py-0 text-muted dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="bx bx-dots-horizontal-rounded"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li><a class="dropdown-item" href="<?= base_url('/detail-admin-ppid/' . encrypt($ppid['id'])); ?>">Detail</a>
                                                                </li>
                                                                <li><a class="dropdown-item" href="<?= base_url('/form-ppid-edit/' . encrypt($ppid['id'])); ?>">Edit</a>
                                                                </li>
                                                                <li><a class="dropdown-item hapus" url="<?= base_url('/ppid/delete/' . encrypt($ppid['id'])); ?>" href="#">Delete</a></li>
                                                            </ul>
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
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>

<!-- Responsive examples -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>

<!-- init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/invoices-list.init.js') ?>"></script>
<script>
    $(".hapus").on("click", function(ev) {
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
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type: "DELETE",
                    url: urlToRedirect,
                    success: function(data) {
                        if (data['status'] == 200) {
                            Swal.fire('Hapus!', "Data berhasil di hapus", 'success').then(function() {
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