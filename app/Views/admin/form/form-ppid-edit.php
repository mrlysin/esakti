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
                            <!-- <div class="card-header">
                                <h4 class="card-title">Textual inputs</h4>
                                <p class="card-title-desc">Here are examples of <code>.form-control</code> applied to each
                                    textual HTML5 <code>&lt;input&gt;</code> <code>type</code>.</p>
                            </div> -->
                            <div class="card-body p-4">
                                <div class="row">

                                    <div class="col-lg-12">
                                        <div>
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Judul</label>
                                                <input name="judul" id="judul" value="<?php echo $konten['judul'] ?>" class="form-control" type="text" placeholder="Judul Berita...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mt-3 mt-lg-0">
                                            <div class="mb-3">
                                                <input name="id" id="id" hidden value="<?php echo encrypt(session('id')) ?>">
                                                <input type="hidden" id="idkat" value="<?php echo $konten['id_kategori'] ?>">
                                                <label for="judul-berita" class="form-label">Kategori</label>
                                                <select name="kategori" id="kategori" class="form-select"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div>
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Tahun</label>
                                                <input name="tahun" id="tahun" value="<?php echo $konten['tahun'] ?>" class="form-control" type="text" placeholder="Tahun...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="keyword-berita" class="form-label">Keterangan</label>
                                            <textarea name="keterangan" class="form-control" id="keterangan"><?php echo $konten['keterangan'] ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Pilih file (.pdf Max 5Mb)</label>
                                            <input type="file" class="form-control" id="file" name="file" accept="application/pdf">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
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
                                    <!-- <div class="col-lg-3">
                                        <button id="crop_button" type="button"
                                            class="btn btn-primary waves-effect waves-light">Simpan</button>
                                    </div> -->
                                    <div class="col-lg-12">
                                        <button id="crop_button" type="button" class="simpan btn btn-primary waves-effect btn-label waves-light"><i class="bx bx-save label-icon"></i> Simpan</button>
                                        <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                                        </button>
                                        <!-- <button id="crop_button" type="button" class="btn btn-primary waves-effect waves-light">Simpan</button> -->
                                    </div>
                                </div>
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
    var save = document.getElementById('crop_button');


    save.addEventListener('click', function() {
        var formData = new FormData();
        file = $('#file')[0].files[0];

        if (file) {
            formData.append('file', file);
            formData.append('id_kategori', $('#kategori').val());
            formData.append('judul', $('#judul').val());
            formData.append('tahun', $('#tahun').val());
            formData.append('keterangan', $('#keterangan').val());
            formData.append('status', $('#stat').val());
            formData.append('user_update', $('#id').val());
            $.ajax("<?php echo base_url('/ppid/update/' . encrypt($konten['id'])) ?>", {
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".loading").show();
                    $(".simpan").hide();
                },
                success: function(result) {
                    console.log(result);
                    if (result['status'] == 200) {
                        $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        setTimeout(function() {
                            window.location = result['id'];
                        }, 1500);
                    } else {
                        $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                    }
                },
                error: function(result) {
                    console.log(result);
                }
            });

        } else {
            var formData = new FormData();
            formData.append('id_kategori', $('#kategori').val());
            formData.append('judul', $('#judul').val());
            formData.append('tahun', $('#tahun').val());
            formData.append('keterangan', $('#keterangan').val());
            formData.append('status', $('#stat').val());
            formData.append('user_update', $('#id').val());
            $.ajax("<?php echo base_url('/ppid/update/' . encrypt($konten['id'])) ?>", {
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".loading").show();
                    $(".simpan").hide();
                },
                success: function(result) {
                    console.log(result);
                    if (result['status'] == 200) {
                        $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        setTimeout(function() {
                            window.location = result['id'];
                        }, 1500);
                    } else {
                        $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                    }
                },
                error: function(result) {
                    console.log(result);
                }
            });
        }
    })

    $.ajax({
        type: 'get',
        url: "<?php echo base_url('ppid/kategori') ?>",
        dataType: 'Json',
        success: function(data) {
            var html = '<option>.:Pilih kategori:.</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                if ($('#idkat').val() == menu[i].id) {
                    s = 'selected';
                } else {
                    s = '';
                }
                html += "<option " + s + " value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#kategori').html(html);
        }
    });
</script>

</body>

</html>