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
                            <div class="card-body p-4">
                                <div id="info"></div>
                                <form id="forminput" novalidate method="post" enctype="multipart/form-data">
                                    <input type="hidden" />
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="form-group mb-3">
                                                <label for="naikke" class="form-label">Naik Ke</label>
                                                <select class="form-control" name="naikke" id="naikke" required>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="form-group mb-3">
                                                <label for="perihal" class="form-label">Perihal</label>
                                                <input type="text" id="perihal" name="perihal" required class="form-control" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="mb-3 row">
                                                <input name="uid" id="uid" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                                                <input type="hidden" name="instansi" id="instansi" value="<?php echo encrypt(session('instansi')) ?>">

                                                <div class="col-md-6 col-sm-12 col-12">
                                                    <label for="kategori" class="form-label">Kategori Surat</label>
                                                    <select required name="kategori" id="kategori" class="form-select"></select>
                                                </div>
                                                <div class="col-md-6 col-sm-12 col-12">
                                                    <label for="kategori" class="form-label">Nomor Agenda</label>
                                                    <div class="input-group">
                                                        <div class="input-group-text" id="kode">X</div>
                                                        <input type="text" class="form-control" id="nomoragenda" name="nomoragenda">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="form-group mb-3">
                                                <label for="nomor" class="form-label">Nomor Surat</label>
                                                <input type="text" id="nomor" name="nomor" required class="form-control" />
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="mb-3">
                                                <label for="tanggal" class="form-label">Tanggal Surat</label>
                                                <input class="form-control" type="date" required name="tanggal" id="tanggal" value="">
                                            </div>
                                        </div>
                                        <?php if (session('level') == 3 || session('level') == 5): ?>
                                            <div class="col-md-6 col-sm-12 col-12">
                                                <div class="mb-3">
                                                    <label for="opd" class="form-label">Asal Surat</label>
                                                    <select class="form-control" name="opd" id="opd" required placeholder="Cari opd...">
                                                        <option value="">.:Pilih OPD:.</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-12 col-12" id="divnmopd" style="display: none;">
                                                <div class="mb-3">
                                                    <label for="tanggal" class="form-label">Nama OPD</label>
                                                    <input class="form-control" type="text" name="nmopd" id="nmopd" value="">
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="col-md-6 col-sm-12 col-12">
                                            <div class="mb-3">
                                                <label for="tanggal" class="form-label">Upload File PDF Max 5 Mb</label>
                                                <input class="form-control" type="file" name="file" accept="application/pdf" id="file" value="">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <button type="submit" class="save btn btn-primary waves-effect btn-label waves-light"><i class="bx bx-save label-icon"></i> Simpan</button>
                                                <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                                    <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                                    Loading...
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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

<script>
    // Inisialisasi Pristine.js untuk validasi
    var formValidator = new Pristine(document.getElementById('forminput'));
</script>

<script>
    $.ajax({
        type: 'get',
        url: "<?php echo base_url('surat/kategori') ?>",
        dataType: 'Json',
        success: function(data) {
            var html = '<option>.:Pilih Kategori:.</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                html += "<option data-kode=" + menu[i].kode + " value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#kategori').html(html);
        }
    });

    $("#kategori").change(function() {
        $("#kode").html($('option:selected', this).data("kode"));
        $.ajax({
            type: 'POST',
            url: "<?php echo base_url('surat/nomoragendasek') ?>",
            dataType: 'Json',
            data: {
                kategori: $('option:selected', this).data("kode"),
            },
            success: function(data) {
                $('#nomoragenda').val(data);
            }
        });
    }).change();

    $(function() {
        $('select.form-control').change(function() {
            var typeId = $(this).val();
            if (typeId == 459) {
                $('#divnmopd').show();
            } else {
                $('#divnmopd').hide();
            }
        });
    });

    $.ajax({
        type: 'get',
        url: "<?php echo base_url('surat/sifat') ?>",
        dataType: 'Json',
        success: function(data) {
            var html = '<option>.:Pilih Sifat:.</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                html += "<option value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#sifat').html(html);
        }
    });

    $("form#forminput").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/addrekapsurat') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".save").hide();
            },
            success: function(data) {
                if (data['status'] == 200) {
                    $('#info').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                    $("#forminput")[0].reset();
                    $(".loading").hide();
                    $(".save").show();
                    setTimeout(function() {
                        $('#info').hide();
                        window.location.href = '<?= base_url('detail-data-surat') ?>' + '/' + data['id'];
                    }, 2000);
                } else {
                    $(".loading").hide();
                    $(".save").show();
                    // Tampilkan pesan error dengan style yang lebih menarik
                    $('#info').html(`
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-error-circle me-2 fs-3"></i>
                                <div>
                                    <h5 class="alert-heading mb-1">Error!</h5>
                                    <p class="mb-0">${data['notif']}</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    // Fokus ke input nomor agenda
                    $('#nomoragenda').focus();
                }
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Choices.js
        var klasifikasiSelect = new Choices('#opd', {
            searchEnabled: true,
            searchPlaceholderValue: "Cari opd...",
            itemSelectText: 'Pilih',
            noResultsText: 'Tidak ada hasil yang ditemukan'
        });

        // AJAX request untuk mengambil data
        $.ajax({
            type: 'get',
            url: "<?php echo base_url('surat/opd') ?>",
            dataType: 'Json',
            success: function(data) {
                var choices = [{
                    value: '',
                    selected: true,
                    disabled: true
                }];

                data['data'].forEach(function(item) {
                    choices.push({
                        value: item.id,
                        label: item.nama,
                        customProperties: {
                            kode: item.kode
                        }
                    });
                });

                klasifikasiSelect.setChoices(choices, 'value', 'label', true);
            }
        });
    });

    $.ajax({
        type: 'get',
        url: "<?php echo base_url('surat/sedian') ?>",
        dataType: 'Json',
        success: function(data) {
            var html = '<option>.:Pilih Naik ke:.</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                html += "<option value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#naikke').html(html);
        }
    });
</script>

</body>

</html>