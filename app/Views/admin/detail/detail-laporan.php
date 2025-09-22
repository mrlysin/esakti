<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>
    <!-- DataTables -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?php echo base_url('public/backend/assets/libs/flatpickr/flatpickr.min.css') ?>">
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


                <!-- <?php print_r($instansi) ?> -->


                <!-- container-fluid -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?php print_r($instansi["nama"]) ?></h4>
                                <p class="card-title-desc">Data rekap surat masuk, surat keluar dan jumlah surat semua OPD di Kabupaten Kendal
                                </p>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="font-size-14 mb-4"><i class="mdi mdi-arrow-right text-primary me-1"></i> Filter berdasarkan tanggal input..</h5>
                                <form class="row gx-3 gy-2 align-items-center" method="get" action="<?= base_url($url) ?>">
                                    <div class="hstack gap-3">
                                        <select required name="tahun" id="tahun" class="form-control me-auto"></select>
                                        <select required name="bulan" id="bulan" class="form-control me-auto"></select>
                                        <button type="submit" class="btn btn-secondary">Submit</button>
                                        <div class="vr"></div>
                                        <button type="reset" class="btn btn-outline-danger">Reset</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Grafik Surat Masuk dan Keluar</h4>
                            </div>
                            <div class="card-body">
                                <div class="col-xl-12">
                                    <div class="card-body">
                                        <input id="id" type="hidden" value="<?= $id ?>">
                                        <div id="column_chart" data-colors='["#2ab57d", "#5156be"]' class="apex-charts" dir="ltr"></div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body p-4">
                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nomor</th>
                                            <th>Kategori</th>
                                            <th>Hal</th>
                                            <th>Tanggal Surat</th>
                                            <th>Tanggal Input</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($data_surat as $surat) { ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $surat['nomor']; ?></td>
                                                <td><?php echo $surat['kategori']; ?></td>
                                                <td><?php echo $surat['hal']; ?></td>

                                                <td><?php echo $surat['tanggal_surat']; ?></td>
                                                <td><?php echo $surat['create_date']; ?></td>
                                                <!-- <td><?php echo $surat['verif']; ?></td> -->

                                                <td>
                                                    <?php if ($surat['verif'] == 1) : ?>
                                                        <div class="badge badge-soft-success font-size-12" style="width: 80px;">
                                                            <i class="mdi mdi-checkbox-marked-circle ms-1"></i> Verif
                                                        </div>
                                                    <?php elseif ($surat['verif'] == 2) : ?>
                                                        <div class="badge badge-soft-danger font-size-12" style="width: 80px;">
                                                            <i class="mdi mdi-close-circle ms-1"></i> Tolak
                                                        </div>
                                                    <?php else : ?>
                                                        <div class="badge badge-soft-warning font-size-12" style="width: 80px;">
                                                            <i class="mdi mdi-timer-sand ms-1"></i> Belum
                                                        </div>
                                                    <?php endif; ?>
                                                </td>

                                                <!-- <td><?php echo $surat['verif_date']; ?></td> -->
                                                <td>
                                                    <div class="d-flex flex-wrap">
                                                        <a href="<?php echo base_url('detail-data-surat/' . encrypt($surat['id'])) ?>" class="btn btn-info waves-effect btn-label waves-light" style="padding-top: 2px; padding-bottom: 2px;">
                                                            <i class="bx bx-folder-open label-icon"></i> Lihat
                                                        </a>
                                                    </div>
                                                </td>

                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end cardaa -->
                    </div> <!-- end col -->
                </div>
                <!-- <?php print_r($data_surat) ?> -->
            </div>
        </div>
        <!-- End Page-content -->
        <?= $this->include('layout/backend/footer') ?>
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>
<!-- pristine js -->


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

<script src="<?php echo base_url('public/backend/assets/libs/flatpickr/flatpickr.min.js') ?>"></script>

<!-- Datatable init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/datatables.init.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/js/pages/laporan-detail.init.js'); ?>"></script>
</body>

</html>