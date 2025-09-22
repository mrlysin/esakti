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
                    <div class="col-lg-3">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Filter Aduan</h4>
                                <p class="card-title-desc">Filter aduan dari kategori yang ada di bawah ini</p>
                            </div>
                            <div class="card-body mb-1">
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($proges as $pro) { ?>
                                        <div>
                                            <a href="<?= base_url('view-admin-aduan/' . encrypt($pro['id'])); ?>" class="btn btn-primary">
                                                <?= $pro['nama'] ?> <span class="badge bg-danger ms-1"><?= $pro['jumlah'] ?></span>
                                            </a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Grafik Aduan</h4>
                                <p class="card-title-desc">Visual aduan dari kategori yang ada</p>
                            </div>
                            <div class="card-body mb-1">
                                <!-- tong, iki dirapike karo gawe pie chart seko progress tampilke nama karo jumlah e-->

                                <div id="chart" style="width:67%; height:100%;"></div>

                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <!-- <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Filter Aduan</h4>
                                <p class="card-title-desc">Filter aduan dari kategori yang ada di bawah ini</p>
                            </div>
                            <div class="card-body mb-1">
                               

                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($proges as $pro) { ?>
                                        <a href="<?= base_url('view-admin-aduan/' . encrypt($pro['id'])); ?>" class="btn btn-primary">
                                            <?= $pro['nama'] ?> <span class="badge bg-danger ms-1"><?= $pro['jumlah'] ?></span>
                                        </a>
                                    <?php } ?>

                                </div>
                            </div>

                            <div id="chart"></div>
                        </div> -->
                        <div class="card">
                            <div class="card-body">
                                <?php if (session('level') == 4) : ?>
                                    <div class="row">
                                        <div class="col-sm">
                                            <div class="mb-4">
                                                <div class="mb-4">
                                                    <a href="<?= base_url('/form-aduan'); ?>" class="btn btn-primary waves-effect waves-light">
                                                        <i class="bx bx-plus me-1"></i> Tambah Aduan
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="table-responsive">
                                    <table class="table align-middle datatable dt-responsive table-check nowrap" style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;">
                                        <thead>
                                            <tr class="bg-transparent">
                                                <th>No</th>
                                                <th>Tiket</th>
                                                <th>Nama</th>
                                                <th>Substansi</th>
                                                <!-- <th>Nomor</th> -->
                                                <th>Jenis</th>

                                                <th>Status</th>
                                                <th style="width: 90px;">Action</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1;
                                            foreach ($konten as $aduan) { ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $no++ ?>
                                                    </td>
                                                    <td>
                                                        <a href="<?= base_url('detail-admin-aduan/' . encrypt($aduan['id'])); ?>" class=" fw-medium text-primary">
                                                            <?php echo $aduan['tiket'] ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <?php echo decrypt($aduan['nama']) ?>
                                                    </td>
                                                    <td>
                                                        <?php echo substr($aduan['substansi'], 0, 50); // Limit to 100 characters 
                                                        ?>..
                                                    </td>

                                                    <!-- <td>
                                                        <?php echo decrypt($aduan['hp']) ?>
                                                    </td> -->
                                                    <td>
                                                        <?php echo $aduan['jenis'] ?>
                                                    </td>

                                                    <td>
                                                        <?php if ($aduan['status'] == 'Selesai') {
                                                            echo '<div class="badge badge-soft-success font-size-12">' . $aduan['status'] . '</div>';
                                                        } else {
                                                            echo '<div class="badge badge-soft-danger font-size-12">' . $aduan['status'] . '</div>';
                                                        } ?>
                                                    </td>

                                                    <td>
                                                        <div class="d-flex flex-wrap">
                                                            <a href="<?= base_url('detail-admin-aduan/' . encrypt($aduan['id'])); ?>" class="btn btn-success waves-effect btn-label waves-light">
                                                                <i class="bx bx-folder-open label-icon"></i> Lihat
                                                            </a>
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
<!-- apexcharts js -->
<!-- <script src="assets/libs/apexcharts/apexcharts.min.js"></script> -->
<script src="<?php echo base_url('public/backend/assets/libs/apexcharts/apexcharts.min.js') ?>"></script>

<!-- apexcharts init -->
<!-- <script src="assets/js/pages/apexcharts.init.js"></script> -->
<script src="<?php echo base_url('public/backend/assets/js/pages/apexcharts.init.js') ?>"></script>
<!-- init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/invoices-list.init.js') ?>"></script>
<script>
    var options = {
        chart: {
            type: 'pie',
        },
        series: [],
        colors: ["#2ab57d", "#5156be", "#fd625e", "#4ba6ef", "#ffbf53", "#6D4C41", "#FFCDD2", "#F57F17", "#F9A825", "#FBC02D", "#AFB42B", "#388E3C", "#00897B", "#00838F", "#1976D2"], // kita akan mengisi ini dengan data dinamis
        labels: [] // kita akan mengisi ini dengan data dinamis
    }

    <?php foreach ($proges as $pro) { ?>
        if (["Draft", "Ditelaah Oleh Irban", "Selesai", "Proses Penugasan"].includes("<?php echo $pro['nama']; ?>")) { // jika $pro['nama'] ada dalam array yang ditentukan
            options.series.push(<?php echo $pro['jumlah']; ?>);
            options.labels.push("<?php echo $pro['jumlah'] . ' - ' . $pro['nama']; ?>"); // gabungan dari $pro['jumlah'] dan $pro['nama']
        }
    <?php } ?>

    var chart = new ApexCharts(
        document.querySelector("#chart"), // ganti "#chart" dengan id elemen HTML tempat Anda ingin menampilkan grafik
        options
    );

    chart.render();
</script>
</body>

</html>