<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>
    <!-- DataTables -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Data User OPD</h4>
                            </div>
                            <div class="card-body p-4">
                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Instansi</th>
                                            <th>Username</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($data_user as $user) { ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $user['nama']; ?></td>
                                                <td><?php echo $user['instansi']; ?></td>
                                                <td><?php echo $user['user_name']; ?></td>
                                                <td>
                                                    <?php if ($user['active'] == 1) : ?>
                                                        <div class="badge badge-soft-success font-size-12">
                                                            <i class="mdi mdi-checkbox-marked-circle ms-1"></i> Active
                                                        </div>
                                                    <?php else : ?>
                                                        <div class="badge badge-soft-danger font-size-12">
                                                            <i class="mdi mdi-timer-sand ms-1"></i> Non Active
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-wrap">
                                                        <button type="button" url="<?= base_url('surat/resetPassword/' . encrypt($user['id'])); ?>" data-username="<?= $user['user_name']; ?>" class="sa-warning btn btn-warning waves-effect btn-label waves-light" style="padding-top: 2px; padding-bottom: 2px;">
                                                            <i class="bx bx-key label-icon"></i> reset
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?= $this->include('layout/backend/footer') ?>
    </div>
</div>
<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>
<!-- pristine js -->
<script src="<?php echo base_url('public/backend/assets/libs/pristinejs/pristine.min.js') ?>"></script>
<!-- form validation -->
<!-- Required datatable js -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<!-- Buttons examples -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/jszip/jszip.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.html5.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.print.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js'); ?>"></script>

<!-- Responsive examples -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js'); ?>"></script>

<script src="<?php echo base_url('public/backend/assets/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>

<!-- Sweet alert init js-->
<!-- <script src="<?php echo base_url('public/backend/assets/js/pages/sweetalert.init.js'); ?>"></script> -->
<!-- Datatable init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/data-user.init.js'); ?>"></script>

</body>

</html>