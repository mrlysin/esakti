<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?php echo base_url('public/backend/assets/croper/cropper.css') ?>" rel="stylesheet" />
    <!-- <link href="public/backend/assets/libs/dropzone/min/dropzone.min.css" rel="stylesheet" type="text/css" /> -->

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
                            <div id="notif"></div>
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div>
                                            <div class="mb-3">
                                                <label for="nama" class="form-label">Nama</label>
                                                <input class="form-control" type="text" placeholder="Nama..." id="nama"
                                                    value="<?php echo $konten['nama'] ?>" name="nama">
                                                <input type="hidden" value="2" id="id_kategori" name="id_kategori">
                                                <input name="id" id="id" hidden
                                                    value="<?php echo encrypt(session('id')) ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                <input class="form-control" type="text"
                                                    value="<?php echo $konten['keterangan'] ?>" name="keterangan"
                                                    placeholder="Keterangan..." id="keterangan">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="status" id="stat" class="form-select">
                                                    <option <?php if ($konten['status'] == 'Draft') {
                                                        echo "selected";
                                                    } ?> value="Draft">Draft</option>
                                                    <option <?php if ($konten['status'] == 'Publish') {
                                                        echo "selected";
                                                    } ?> value="Publish">Publish</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div>
                                            <div class="mb-3">
                                                <label for="video" class="form-label">Video Youtube iframe</label>
                                                <input class="form-control" type="text" name="video"
                                                    value='<?php echo $konten['video'] ?>' placeholder="Video..."
                                                    id="video">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-12">
                                        <button id="crop_button" type="button" class="btn btn-primary waves-effect waves-light">Simpan</button>
                                    </div> -->
                                    <div class="col-lg-12">
                                        <button id="crop_button" type="button"
                                            class="simpan btn btn-primary waves-effect btn-label waves-light"><i
                                                class="bx bx-save label-icon"></i> Simpan</button>
                                        <button type="button" disabled style="display:none;"
                                            class="loading btn btn-light waves-effect">
                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                            Loading
                                        </button>
                                        <!-- <button id="crop_button" type="button" class="btn btn-primary waves-effect waves-light">Simpan</button> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
            </div> <!-- container-fluid -->
        </div>
        <?= $this->include('layout/backend/footer') ?>
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

<script>
    var save = document.getElementById('crop_button');
    save.addEventListener('click', function () {
        var formData = new FormData();
        formData.append('id_kategori', $('#id_kategori').val());
        formData.append('nama', $('#nama').val());
        formData.append('keterangan', $('#keterangan').val());
        formData.append('video', $('#video').val());
        formData.append('status', $('#stat').val());
        formData.append('user_update', $('#id').val());
        $.ajax("<?php echo base_url('/galeri/videoedit/' . encrypt($konten['id'])) ?>", {
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function (result) {
                console.log(result);
                if (result['status'] == 200) {
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function () {
                        window.location = result['id'];
                    }, 1500);
                } else {
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                }
            },
            error: function (result) {
                console.log(result);
            }
        });

    })
</script>

</body>

</html>