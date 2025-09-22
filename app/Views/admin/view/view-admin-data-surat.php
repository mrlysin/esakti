<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>
    <!-- DataTables -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" />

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
                                <div class="row">
                                    <div class="col-md-8">
                                        <a href="<?php echo base_url('view-admin-data-surat/' . $kode) ?>" class="sa-primary btn btn-primary waves-effect btn-label waves-light">
                                            <i class="mdi mdi-home label-icon"></i> All
                                        </a>
                                        <a href="<?php echo base_url('view-admin-data-surat/' . $kode . '?status=' . encrypt(0)) ?>" class="sa-primary btn btn-primary waves-effect btn-label waves-light">
                                            <i class="bx bx-up-arrow-alt label-icon"></i> Naik
                                            <?php if ($verif['naik'] > 0 and session('level') == 4): ?>
                                                <span class="badge bg-danger ms-1"><?= $verif['naik'] ?></span>
                                            <?php endif; ?>
                                        </a>
                                        <a href="<?php echo base_url('view-admin-data-surat/' . $kode . '?status=' . encrypt(1)) ?>" class="sa-primary btn btn-primary waves-effect btn-label waves-light">
                                            <i class="bx bx-down-arrow-alt label-icon"></i> Turun
                                            <?php if ($verif['asman'] > 0 and (session('level') == 3 || session('level') == 2)): ?>
                                                <span class="badge bg-danger ms-1"><?= $verif['asman'] ?></span>
                                            <?php endif; ?>
                                        </a>
                                        <a href="<?php echo base_url('view-admin-data-surat/' . $kode . '?status=' . encrypt(4)) ?>" class="sa-primary btn btn-warning waves-effect btn-label waves-light">
                                            <i class="mdi mdi-pencil label-icon"></i> Koreksi
                                        </a>
                                        <a href="<?php echo base_url('view-admin-data-surat/' . $kode . '?status=' . encrypt(2)) ?>" class="sa-primary btn btn-light waves-effect btn-label waves-light">
                                            <i class="mdi mdi-folder-open label-icon"></i> Disposisi
                                        </a>
                                        <a href="<?php echo base_url('view-admin-data-surat/' . $kode . '?status=' . encrypt(3)) ?>" class="sa-primary btn btn-success waves-effect btn-label waves-light">
                                            <i class="mdi mdi-checkbox-marked-circle-outline label-icon"></i> Selesai
                                        </a>
                                    </div>
                                    <div class="col-md-4 float-end">
                                        <div class="input-group mb-3 float-end">
                                            <input type="text" id="searchInput" class="form-control" placeholder="Tips: #DISKOMINFO-keyword">
                                            <button class="btn btn-primary" type="button" id="resetSearch">
                                                <i class="bx bx-search-alt"></i> Cari
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body p-4">
                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>No.Agenda</th>
                                            <th>Naikke</th>
                                            <th>OPD</th>
                                            <th>No.Surat</th>
                                            <th>Kategori</th>
                                            <th>Hal</th>
                                            <th>Tanggal Surat</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($data_surat as $surat) { ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php if (session('level') != 5) {
                                                        echo $surat['nomor_agenda'];
                                                    } else {
                                                        echo $surat['nomor_agenda_sek'];
                                                    }  ?>
                                                    <p><small class="text-muted">Tgl Ag.
                                                            <?php
                                                            if (session('level') != 5) {
                                                                if (!empty($surat['nomor_agenda_date'])) {
                                                                    echo date('d-m-Y', strtotime($surat['nomor_agenda_date']));
                                                                } else {
                                                                    echo '-';
                                                                }
                                                            } else {
                                                                if (!empty($surat['nomor_agenda_sek_date'])) {
                                                                    echo date('d-m-Y', strtotime($surat['nomor_agenda_sek_date']));
                                                                } else {
                                                                    echo '-';
                                                                }
                                                            }
                                                            ?>
                                                        </small>
                                                    </p>
                                                </td>
                                                <td>
                                                    <?= $surat['naikke']   ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $opd_text = $surat['alias'];
                                                    if (!empty($surat['namaopdluar'])) {
                                                        $opd_text .= " :: " . $surat['namaopdluar'];
                                                    }
                                                    // Batasi 20 karakter dan tambahkan "..." jika lebih panjang
                                                    $short_opd = strlen($opd_text) > 20 ? substr($opd_text, 0, 30) . "..." : $opd_text;
                                                    ?>
                                                    <span style="display: none;">
                                                        <?php echo $surat['instansi'];
                                                        if (!empty($surat['namaopdluar'])) {
                                                            echo " :: " . $surat['namaopdluar'];
                                                        } ?>
                                                    </span>
                                                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo $surat['instansi'];
                                                                                                                if (!empty($surat['namaopdluar'])) {
                                                                                                                    echo " :: " . $surat['namaopdluar'];
                                                                                                                } ?>">
                                                        <?php echo $short_opd; ?>
                                                    </a>
                                                </td>
                                                <td><?php echo $surat['nomor']; ?></td>
                                                <td><?php echo $surat['kategori']; ?></td>
                                                <!-- <td><?php echo $surat['hal']; ?></td> -->
                                                <td>
                                                    <?php
                                                    $hal_text = $surat['hal'];
                                                    $short_hal = strlen($hal_text) > 30 ? substr($hal_text, 0, 30) . "..." : $hal_text;
                                                    ?>
                                                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo $hal_text; ?>">
                                                        <?php echo $short_hal; ?>
                                                    </a>
                                                </td>
                                                <td><?php echo $surat['tanggal_surat']; ?></td>


                                                <td>
                                                    <?php if ($surat['verif'] == 0) : ?>
                                                        <div class="badge badge-soft-primary font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-send ms-1"></i> Sudah Dikirim Ke TA
                                                        </div>
                                                    <?php elseif ($surat['verif'] == 1) : ?>
                                                        <div class="badge badge-soft-info font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-account-check ms-1"></i> Sudah Asman/Turun
                                                        </div>
                                                    <?php elseif ($surat['verif'] == 2) : ?>
                                                        <div class="badge badge-soft-dark font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-folder-open ms-1"></i> Sudah di Disposisi
                                                        </div>
                                                    <?php elseif ($surat['verif'] == 3) : ?>
                                                        <div class="badge badge-soft-success font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-checkbox-marked-circle-outline ms-1"></i> Surat di diambil
                                                        </div>
                                                    <?php elseif ($surat['verif'] == 4) : ?>
                                                        <div class="badge badge-soft-warning font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-pencil ms-1"></i> Perlu Koreksi
                                                        </div>
                                                    <?php elseif ($surat['verif'] == 5) : ?>
                                                        <div class="badge badge-soft-secondary font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-upload ms-1"></i> Di TU Sekda
                                                        </div>
                                                    <?php elseif ($surat['verif'] == 6) : ?>
                                                        <div class="badge badge-soft-dark font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-upload-multiple ms-1"></i> Di TU Bupati
                                                        </div>
                                                    <?php else : ?>
                                                        <div class="badge badge-soft-danger font-size-12" style="width: auto;">
                                                            <i class="mdi mdi-alert ms-1"></i> -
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

                        <!-- <div class="card">
                            <div class="card-body p-4">
                                <h5 class="font-size-14 mb-4"><i class="mdi mdi-arrow-right text-primary me-1"></i> Filter berdasarkan tanggal input..</h5>
                                <form class="row gx-3 gy-2 align-items-center" method="get" action="<?= base_url('view-admin-data-surat') ?>">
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
                        </div> -->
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
<script src="<?php echo base_url('public/backend/assets/libs/pristinejs/pristine.min.js') ?>"></script>
<!-- form validation -->
<script src="<?php echo base_url('public/backend/assets/js/pages/form-validation.init.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/js/pages/form-advanced.init.js') ?>"></script>


<!-- Required datatable js -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<!-- Buttons examples -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/jszip/jszip.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/pdfmake/build/pdfmake.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/pdfmake/build/vfs_fonts.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.html5.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.print.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js'); ?>"></script>

<!-- Responsive examples -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js'); ?>"></script>

<!-- Datatable init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/datatables.init.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/js/pages/data-surat.init.js'); ?>"></script>
<script>
    $(document).ready(function() {
        let table = $('#datatable-buttons').DataTable();

        $('#searchInput').on('keyup', function() {
            let input = this.value.toLowerCase();
            let opdFilter = '';
            let globalFilter = '';
            let dateFilter = '';

            // Jika input diawali dengan "#", gunakan logika pencarian spesifik
            if (input.startsWith('#')) {
                let parts = input.substring(1).split('-');
                opdFilter = parts[0]; // Filter OPD
                if (parts.length > 1) {
                    if (parts[parts.length - 1].match(/^\d{4}-\d{2}-\d{2}$/)) {
                        dateFilter = parts.pop(); // Tanggal
                    }
                    globalFilter = parts.slice(1).join('-'); // Keyword
                }

                // Terapkan filter spesifik
                table.column(2).search(opdFilter); // Filter OPD
                table.search(globalFilter); // Pencarian global untuk keyword
                table.column(6).search(dateFilter); // Filter tanggal
            } else {
                // Jika tidak ada "#", gunakan pencarian global di semua kolom
                table.search(input); // Pencarian global
                table.column(2).search(''); // Reset filter OPD
                table.column(6).search(''); // Reset filter tanggal
            }

            table.draw();
        });
    });
</script>
</body>

</html>