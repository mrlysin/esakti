<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>
    <!-- DataTables -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="public/backend/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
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
                    <!-- FORM -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body p-4">
                                <h5 class="font-size-14 mb-4"><i class="mdi mdi-arrow-right text-primary me-1"></i> Filter berdasarkan tahun dan bulan</h5>
                                <form class="row gx-3 gy-2 align-items-center" method="get" action="<?= base_url('view-admin-laporan') ?>">
                                    <div class="hstack gap-3">
                                        <select name="tahun" id="tahun" class="form-control me-auto" required></select>
                                        <select name="bulan" id="bulan" class="form-control me-auto">
                                            <option value="">.:Pilih Bulan:.</option>
                                            <?php
                                            $getBulan = getBulan();
                                            $selectedBulan = "";
                                            foreach ($getBulan as $num => $nama) {
                                                $selectedBulan = (service('request')->getGet('bulan') == $num) ? "selected='selected'" : "";
                                                echo "<option $selectedBulan value=\"$num\">$nama</option>";
                                            }
                                            ?>
                                        </select>
                                        <select name="kategori" id="kategori" class="form-control me-auto">
                                            <option value="">.:Pilih Kategori:.</option>
                                            <?php foreach ($kategori as $kat) {
                                                $selectedKategori = (service('request')->getGet('kategori') == $kat['kode']) ? "selected='selected'" : "";
                                                echo "<option $selectedKategori value=\"{$kat['kode']}\">{$kat['kode']}</option>";
                                            } ?>
                                        </select>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- CHART -->
                    <!-- <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Grafik Surat Masuk dan Keluar</h4>
                            </div>
                            <div class="card-body">
                                <input id="jenis" type="hidden" value="<?= $jenis ?>">
                                <div id="grafikOpd" data-colors='["#5156be", "#34c38f"]' class="apex-charts"></div>
                            </div>
                        </div>
                    </div> -->
                    <!-- end row -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body p-4">
                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="vertical-align: middle; text-align: center;">No</th>
                                            <th rowspan="2" style="vertical-align: middle;">Kode</th>
                                            <th rowspan="2" style="vertical-align: middle;">Tahun</th>
                                            <th rowspan="2" style="vertical-align: middle;">Bulan</th>
                                            <th colspan="7" style="vertical-align: middle; text-align: center;">Proses Status</th>
                                            <th rowspan="2" style="vertical-align: middle; text-align: center;">Jumlah</th>
                                        </tr>
                                        <tr>
                                            <th style="text-align: center;">Sekda</th>
                                            <th style="text-align: center;">Bupati</th>
                                            <th style="text-align: center;">TA</th>
                                            <th style="text-align: center;">Koreksi</th>
                                            <th style="text-align: center;">Asman</th>
                                            <th style="text-align: center;">Disposisi</th>
                                            <th style="text-align: center;">Selesai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($data_surat as $surat) { ?>
                                            <tr>
                                                <td style="text-align: center;"><?php echo $no++; ?></td>
                                                <td><?php echo $surat['kode']; ?></td>
                                                <td><?php echo $surat['tahun']; ?></td>
                                                <td><?php echo namaBulan($surat['bulan']); ?></td>
                                                <td style="text-align: center;"><?php echo $surat['tu_sekda']; ?></td>
                                                <td style="text-align: center;"><?php echo $surat['tu_bupati']; ?></td>
                                                <td style="text-align: center;"><?php echo $surat['ta_bupati']; ?></td>
                                                <td style="text-align: center;"><?php echo $surat['koreksi']; ?></td>
                                                <td style="text-align: center;"><?php echo $surat['asman']; ?></td>
                                                <td style="text-align: center;"><?php echo $surat['disposisi']; ?></td>
                                                <td style="text-align: center;"><?php echo $surat['selesai']; ?></td>
                                                <td style="text-align: center;"><?php echo $surat['jml']; ?></td>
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



<!-- Datatable init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/datatables.init.js'); ?>"></script>


<script src="<?php echo base_url('public/backend/assets/js/pages/laporan.init.js'); ?>"></script>
</body>

</html>