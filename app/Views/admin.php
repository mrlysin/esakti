<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <!-- plugin css -->
    <link href="public/backend/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />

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
                    <div class="col-xl-12 pb-1">
                        <?= $alert['password'] ?>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-success alert-border-left">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">Surat Masuk Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value fw-bold" data-target="<?php echo $surat['surat_masuk_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart1" data-colors='["#5156be"]' class="apex-charts"></div>
                                    </div>
                                </div>

                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['surat_masuk'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_nota_dinas']); ?>
                                    </span>
                                </div>
                            </div>

                            <?php if (session('level') == 4 && $surat['surat_masuk_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/SRT?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['surat_masuk_sb'] ?>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['surat_masuk_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/SRT?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['surat_masuk_sv'] ?>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>


                        <style>
                            .card-hover:hover {
                                background-color: #f8f9fa;
                                /* Warna abu-abu terang saat hover */
                                transition: background-color 0.3s ease-in-out;
                            }
                        </style>

                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-info alert-border-left">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">Nota Dinas Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value" data-target="<?php echo $surat['nota_dinas_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart2" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                                    </div>
                                </div>
                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['nota_dinas'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_nota_dinas']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (session('level') == 4 && $surat['nota_dinas_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ND?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['nota_dinas_sb'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['nota_dinas_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ND?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['nota_dinas_sv'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-danger alert-border-left">

                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">SK Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value" data-target="<?php echo $surat['sk_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart3" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                                    </div>
                                </div>
                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['sk'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_nota_dinas']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (session('level') == 4 && $surat['sk_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ASMAN?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['sk_sb'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['sk_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ASMAN?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['sk_sv'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>

                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-warning alert-border-left">

                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">Perbub/Perda Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value" data-target="<?php echo $surat['perbup_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart4" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                                    </div>
                                </div>
                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['perbup'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_perbup']); ?>
                                    </span>
                                </div>

                            </div>
                            <?php if (session('level') == 4 && $surat['perbup_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ASMAN?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['perbup_sb'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['perbup_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ASMAN?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['perbup_sv'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-success alert-border-left">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">Proposal Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value" data-target="<?php echo $surat['proposal_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart5" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                                    </div>
                                </div>

                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['proposal'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_proposal']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (session('level') == 4 && $surat['proposal_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/PSL?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['proposal_sb'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['proposal_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/PSL?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['proposal_sv'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-info alert-border-left">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">Undangan Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value" data-target="<?php echo $surat['surat_undangan_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart6" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                                    </div>
                                </div>
                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['surat_undangan'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_surat_undangan']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (session('level') == 4 && $surat['surat_undangan_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/UND?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['surat_undangan_sb'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['surat_undangan_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/UND?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['surat_undangan_sv'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-danger alert-border-left">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">Surat Keluar Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value" data-target="<?php echo $surat['surat_keluar_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart7" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                                    </div>
                                </div>
                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['surat_keluar'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_surat_keluar']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (session('level') == 4 && $surat['surat_keluar_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/SRT?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['surat_keluar_sb'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['surat_keluar_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/SRT?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['surat_keluar_sv'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card card-h-100 position-relative card-hover  alert-warning alert-border-left">
                            <div class="card-body ">
                                <div class="row align-items-center ">
                                    <div class="col-6">
                                        <span class="text-muted mb-2 lh-1 d-block text-truncate">Asman Bulan Ini</span>
                                        <h4 class="mb-3 text-dark">
                                            <span class="counter-value" data-target="<?php echo $surat['kerjasama_bulan_ini'] ?>">0</span>
                                        </h4>
                                    </div>
                                    <div class="col-6">
                                        <div id="mini-chart8" data-colors='["#5156be"]' class="apex-charts mb-2"></div>
                                    </div>
                                </div>

                                <hr class="my-2" style="border-top: 2px dotted;">

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-size-13">Total: <b><?php echo number_format($surat['kerjasama'], 0, ",", ".") ?></b></span>
                                    <span class="text-muted font-size-13">|</span>
                                    <span class="text-muted font-size-13">
                                        <i class="bx bx-time-five "></i>
                                        <?php echo HrTgl_Indo($surat['terakhir_kerjasama']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (session('level') == 4 && $surat['kerjasama_sb'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ASMAN?status=' . encrypt(0)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['kerjasama_sb'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php elseif ((session('level') == 3 || session('level') == 2) && $surat['kerjasama_sv'] != 0) : ?>
                                <a href="<?php echo base_url('view-admin-data-surat/ASMAN?status=' . encrypt(1)) ?>">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 1.2em;">
                                        <?= $surat['kerjasama_sv'] ?>
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-xl-8">
                        <!-- card -->
                        <div class="card">
                            <!-- card body -->
                            <div class="card-body">
                                <div class="d-flex flex-wrap align-items-center mb-4">
                                    <h5 class="card-title me-2">Grafik Tahun <?= date('Y') ?></h5>
                                    <div class="ms-auto">
                                        <div>
                                            <button type="button" class="btn btn-soft-light waves-effect btn-sm" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Grafik batang yang menampilkan surat masuk dan surat keluar dalam rentang 1 tahun, dan menampilkan 3 teratas paling banyak menginput">
                                                <i class="text-muted bx bx bx-info-circle"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="row align-items-center">
                                    <div class="col-xl-8">
                                        <div>
                                            <div id="market-overview" data-colors='["#64bb82", "#5cb8f4", "#fd6f5e", "#5173ce", "#ff6384", "#36a2eb", "#cc65fe", "#ffce56"]' class="apex-charts"></div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="p-4">
                                            <?php $no = 1;
                                            foreach ($instansi as $opd) {
                                                if ($no == 1) {
                                                    echo '<div class="mt-0">';
                                                } else {
                                                    echo '<div class="mt-3">';
                                                }
                                            ?>

                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm m-auto">
                                                        <span class="avatar-title rounded-circle bg-light-subtle text-dark font-size-16">
                                                            <?= $no++; ?>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <span class="font-size-12"><?= strtoupper($opd['alias']) ?></span>
                                                    </div>

                                                    <!-- <div class="flex-shrink-0">
                                                        <span class="badge rounded-pill bg-success-subtle text-success font-size-12 fw-medium">+2.5%</span>
                                                    </div> -->
                                                </div>
                                        </div>
                                    <?php } ?>

                                    <div class="mt-4 pt-2">
                                        <a href="<?= base_url('view-admin-data-surat') ?>" class="btn btn-primary w-100">Lihat selengkapnya<i class="mdi mdi-arrow-right ms-1"></i></a>
                                    </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row-->

                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Input Terakhir</h4>
                            <div class="ms-auto">
                                <div>
                                    <button type="button" class="btn btn-soft-light waves-effect btn-sm" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Menampilkan histori inputan surat masuk dan keluar terkini">
                                        <i class="text-muted bx bx bx-info-circle"></i>
                                    </button>
                                </div>
                            </div>
                        </div><!-- end card header -->

                        <div class="card-body px-0" style="height: 432px;">
                            <div class="tab-content">
                                <div class="tab-pane active" id="transactions-all-tab" role="tabpanel">
                                    <div class="table-responsive px-3" data-simplebar style="max-height: 400px;">
                                        <table class="table align-middle table-nowrap table-borderless">
                                            <tbody>
                                                <?php foreach ($limit as $lima) { ?>
                                                    <tr>
                                                        <td style="width: 50px;">
                                                            <?php if ($lima['id_kategori'] == 1) { ?>
                                                                <div class="font-size-22 text-success">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } elseif ($lima['id_kategori'] == 2) { ?>
                                                                <div class="font-size-22 text-info">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } elseif ($lima['id_kategori'] == 3) { ?>
                                                                <div class="font-size-22 text-danger">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } elseif ($lima['id_kategori'] == 4) { ?>
                                                                <div class="font-size-22 text-primary">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } elseif ($lima['id_kategori'] == 5) { ?>
                                                                <div class="font-size-22 text-warning">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } elseif ($lima['id_kategori'] == 6) { ?>
                                                                <div class="font-size-22 text-secondary">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } elseif ($lima['id_kategori'] == 7) { ?>
                                                                <div class="font-size-22 text-dark">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } elseif ($lima['id_kategori'] == 8) { ?>
                                                                <div class="font-size-22 text-muted">
                                                                    <i title="<?= $lima['kategori'] ?>" class="bx bx-right-top-arrow-circle"></i>
                                                                </div>
                                                            <?php } ?>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <h5 class="font-size-14 mb-1"><?= strtoupper($lima['alias']) ?></h5>
                                                                <p class="text-muted mb-0 font-size-12"><?= '<a href="' . base_url('detail-data-surat/' . encrypt($lima['id'])) . '">' . $lima['nomor'] . '</a> - ' . Tglwkt_Indo($lima['create_date']) ?></p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                        <!-- <div class="mt-4 pt-2">
                                            <a href="<?= base_url('view-admin-rekapsurat') ?>" class="btn btn-primary w-100">Lihat selengkapnya<i class="mdi mdi-arrow-right ms-1"></i></a>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            <!-- end tab content -->
                        </div>
                        <!-- end card body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
            </div>
            <div class="row">
                <div class="col-xl-6">
                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-center mb-4">
                                <h5 class="card-title me-2">Diagram Total Surat</h5>
                                <div class="ms-auto">
                                    <div>
                                        <button type="button" class="btn btn-soft-light waves-effect btn-sm" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Grafik pie chart menampilkan presentase surat masuk dan surat keluar serta kapan terakhir di inputkan">
                                            <i class="text-muted bx bx bx-info-circle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="row align-items-center">
                                <div class="col-sm-6">
                                    <div id="wallet-balance" data-colors='["#64bb82", "#5cb8f4", "#fd6f5e", "#5173ce", "#ff6384", "#36a2eb", "#cc65fe", "#ffce56"]' class="apex-charts"></div>
                                </div>
                                <div class="col-sm-6 align-self-center">
                                    <div class="mt-4 mt-sm-0">
                                        <div class="row">
                                            <div class="col-6">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-success"></i> Surat Masuk</p>
                                                <h6><?= $surat['surat_masuk'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_masuk']) ?></span></h6>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-info"></i> Nota Dinas</p>
                                                <h6><?= $surat['nota_dinas'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_nota_dinas']) ?></span></h6>
                                            </div>
                                            <div class="col-6 mt-2">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-danger"></i> SK</p>
                                                <h6><?= $surat['sk'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_sk']) ?></span></h6>
                                            </div>
                                            <div class="col-6 mt-2">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-primary"></i> Perbup / Perda</p>
                                                <h6><?= $surat['perbup'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_perbup']) ?></span></h6>
                                            </div>
                                            <div class="col-6 mt-2">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-warning"></i> Surat Keluar</p>
                                                <h6><?= $surat['surat_keluar'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_surat_keluar']) ?></span></h6>
                                            </div>
                                            <div class="col-6 mt-2">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-secondary"></i> Surat Undangan</p>
                                                <h6><?= $surat['surat_undangan'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_surat_undangan']) ?></span></h6>
                                            </div>
                                            <div class="col-6 mt-2">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-muted"></i> Proposal</p>
                                                <h6><?= $surat['proposal'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_proposal']) ?></span></h6>
                                            </div>
                                            <div class="col-6 mt-2">
                                                <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2" style="color: orange;"></i> Asman</p>
                                                <h6><?= $surat['kerjasama'] ?> <span class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo($surat['terakhir_kerjasama']) ?></span></h6>
                                            </div>
                                            <div class="col-12 mt-4 d-flex justify-content-between align-items-center">
                                                <div>
                                                    <p class="mb-2"><i class="mdi mdi-circle align-middle font-size-10 me-2 text-dark"></i> <strong>Jumlah Surat</strong></p>
                                                    <p class="text-muted font-size-14 fw-normal">- <?= Tgl_Indo(date('Y-m-d')) ?></p>
                                                </div>
                                                <h2 class="fw-bold display-4"><?= $surat['total'] ?></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end card -->
                </div>
                <!-- end col -->
                <div class="col-xl-6">

                    <!-- card -->
                    <div class="card card-h-100">
                        <!-- card body -->
                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-center mb-4">
                                <h5 class="card-title me-2">Presentase Verifikasi</h5>
                                <div class="ms-auto">
                                    <div>
                                        <button type="button" class="btn btn-soft-light waves-effect btn-sm" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Menampilkan presentasi verifikasi yang belum , sudah dan di tolak suratnya">
                                            <i class="text-muted bx bx bx-info-circle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="percentage-display"></div>
                            <div class="row align-items-center">
                                <div class="col-sm">
                                    <div id="invested-overview" data-colors='["#5156be", "#34c38f"]' class="apex-charts"></div>
                                </div>
                                <div class="col-sm align-self-center">
                                    <div class="mt-4 mt-sm-0">
                                        <p class="mb-1">NAIK</p>
                                        <h4><?= $verif['naik'] ?></h4>

                                        <p class="text-muted mb-4"> terakhir verif : <?= TglWkt_Indo($verif['terakhir_verif'])  ?> </p>

                                        <div class="row g-0">
                                            <div class="col-6">
                                                <div>
                                                    <p class="mb-2 text-muted text-uppercase font-size-11">TURUN / ASMAN</p>
                                                    <h5 class="fw-medium"><?= $verif['asman'] ?></h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div>
                                                    <p class="mb-2 text-muted text-uppercase font-size-11">DISPOSISI</p>
                                                    <h5 class="fw-medium"><?= $verif['dispo'] ?></h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div>
                                                    <p class="mb-2 text-muted text-uppercase font-size-11">SELESAI / DIAMBIL</p>
                                                    <h5 class="fw-medium"><?= $verif['diambil'] ?></h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div>
                                                    <p class="mb-2 text-muted text-uppercase font-size-11">Koreksi</p>
                                                    <h5 class="fw-medium"><?= $verif['koreksi'] ?></h5>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-2">
                                            <a href="<?= base_url('view-admin-data-surat') ?>" class="btn btn-primary btn-sm">View more <i class="mdi mdi-arrow-right ms-1"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- end col -->


                    </div>
                    <!-- end row -->
                </div>
                <!-- end col -->
            </div> <!-- end row-->

            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Online</h5>
                        <p class="card-text">IP : <?php echo thisIP() ?></p>
                        <p class="card-text"><small class="text-muted">Date : <?php echo TglWkt_Indo(date('Y-m-d H:i:s'))  ?></small></p>
                    </div>
                </div>
            </div><!-- end col -->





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
<script src="<?php echo base_url('public/backend/assets/js/pages/dashboard.init.js') ?>"></script>
</body>

</html>