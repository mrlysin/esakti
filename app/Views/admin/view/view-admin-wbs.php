<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <!-- flatpickr css -->
    <link href="public/backend/assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css">

    <!-- DataTables -->
    <link href="public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="public/backend/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />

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
                                <!-- <div class="row">
                                    <div class="col-sm">
                                        <div class="mb-4">
                                            <button type="button" class="btn btn-primary waves-effect waves-light"><i class="bx bx-plus me-1"></i> Tambah WBS</button>
                                        </div>
                                    </div>

                                </div> -->
                                <!-- end row -->

                                <div class="table-responsive">
                                    <table class="table align-middle datatable dt-responsive table-check nowrap" style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;">
                                        <thead>
                                            <tr class="bg-transparent">

                                                <th>NIP</th>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Telepon</th>
                                                <th>Status</th>
                                                <!-- <th style="width: 150px;">Download Pdf</th> -->
                                                <th style="width: 90px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>









                                            <tr>


                                                <td><a href="javascript: void(0);" class="text-body fw-medium">199504202023211009</a> </td>
                                                <td>
                                                    Dicky Satria
                                                </td>
                                                <td>diskominfo@gmail.com</td>

                                                <td>
                                                    085777444837
                                                </td>
                                                <td>
                                                    <div class="badge badge-soft-success font-size-12">Selesai</div>
                                                </td>
                                                <!-- <td>
                                                    <div>
                                                        <button type="button" class="btn btn-soft-light btn-sm w-xs waves-effect btn-label waves-light"><i class="bx bx-download label-icon"></i> Pdf</button>
                                                    </div>
                                                </td> -->
                                                <td>
                                                    <div class="d-flex flex-wrap">
                                                        <a href="<?= base_url('/detail-admin-wbs'); ?>" class="btn btn-info waves-effect btn-label waves-light">
                                                            <i class="bx bx-folder-open label-icon"></i> Lihat
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>


                                                <td><a href="javascript: void(0);" class="text-body fw-medium">199504202023211008</a> </td>
                                                <td>
                                                    Farid Istiqlal
                                                </td>
                                                <td>kendalkab@gmail.com</td>

                                                <td>
                                                    085777994837
                                                </td>
                                                <td>
                                                    <div class="badge badge-soft-warning font-size-12">Belum di tindak</div>
                                                </td>
                                                <!-- <td>
                                                    <div>
                                                        <button type="button" class="btn btn-soft-light btn-sm w-xs waves-effect btn-label waves-light"><i class="bx bx-download label-icon"></i> Pdf</button>
                                                    </div>
                                                </td> -->
                                                <td>
                                                    <div class="d-flex flex-wrap">
                                                        <a href="<?= base_url('/detail-admin-wbs'); ?>" class="btn btn-info waves-effect btn-label waves-light">
                                                            <i class="bx bx-folder-open label-icon"></i> Lihat
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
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
<script src="public/backend/assets/libs/flatpickr/flatpickr.min.js"></script>

<!-- Required datatable js -->
<script src="public/backend/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="public/backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>

<!-- Responsive examples -->
<script src="public/backend/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="public/backend/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<!-- init js -->
<script src="public/backend/assets/js/pages/invoices-list.init.js"></script>

</body>

</html>