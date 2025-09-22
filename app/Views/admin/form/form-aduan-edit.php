<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?php echo base_url('public/backend/assets/croper/cropper.css') ?>" rel="stylesheet" />
    <link href="<?php echo base_url('public/backend/assets/libs/dropzone/min/dropzone.min.css') ?>" rel="stylesheet" type="text/css" />

    <!-- <style>
        .image_container {
            width: 100%;
            height: 20px;
            border-radius: 5px;
            border: #dedede solid 1px;
            margin: 5px;
        }
    </style> -->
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
                        <div id="notif"></div>
                        <div class="card">
                            <div class="card-body p-4">
                                <form id="aduan" method="POST">
                                    <div class="row">

                                        <div class="col-lg-6">
                                            <div class="mt-3 mt-lg-0">
                                                <div class="mb-3">
                                                    <input name="id" id="id" hidden value="<?php echo encrypt(session('id')) ?>">
                                                    <label for="jenis" class="form-label">Jenis</label>
                                                    <select name="jenis" id="jenis" class="form-select"></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="nama" class="form-label">Nama</label>
                                                    <input name="nama" value="<?= decrypt($aduan['nama']) ?>" id="nama" class="form-control" type="text" placeholder="Nama...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mt-3 mt-lg-0">
                                                <div class="mb-3">
                                                    <label for="judul-berita" class="form-label">No. Hp</label>
                                                    <input name="hp" value="<?= decrypt($aduan['hp']) ?>" id="hp" class="form-control" type="text" placeholder="No. Hp...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Pihak Terlibat</label>
                                                <input name="pihak_terlibat" value="<?= $aduan['pihak_terlibat'] ?>" id="pihak_terlibat" class="form-control" type="text" placeholder="Pihak Terlibat...">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Substansi</label>
                                                <textarea name="substansi" class="form-control" id="substansi"><?= $aduan['substansi'] ?></textarea>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Tanggal Kejadian</label>
                                                <input name="tanggal" value="<?= date('Y-m-d', strtotime($aduan['waktu'])) ?>" id="tanggal" class="form-control" type="date" placeholder="Tanggal Kejadian...">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Waktu Kejadian</label>
                                                <input name="waktu" id="waktu" value="<?= date("H:i", strtotime($aduan['waktu'])); ?>" class="form-control" type="time" placeholder="Waktu Kejadian...">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Tempat Kejadian</label>
                                                <input name="tempat" value="<?= $aduan['tempat'] ?>" id="tempat" class="form-control" type="text" placeholder="Tempat Kejadian...">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Kronologi</label>
                                                <textarea name="kronologi" class="form-control" id="kronologi"><?= $aduan['kronologi'] ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <button id="simpan" type="submit" class="simpan btn btn-primary waves-effect btn-label waves-light">
                                                <i class="bx bx-save label-icon"></i> Simpan
                                            </button>
                                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- end col -->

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

<script src="<?php echo base_url('public/backend/assets/js/app.js') ?>"></script>


<script type="text/javascript">
    $("form#aduan").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('aduan/update/' . encrypt($aduan['id'])) ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $.ajax({
        type: 'get',
        url: "<?php echo base_url('aduan/jenis') ?>",
        dataType: 'Json',
        success: function(data) {
            var html = '<option>.:Pilih Jenis:.</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                if (menu[i].id == "<?= $aduan['jenis'] ?>") {
                    s = 'selected';
                } else {
                    s = '';
                }
                html += "<option " + s + " value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#jenis').html(html);
        }
    });
</script>

</body>

</html>