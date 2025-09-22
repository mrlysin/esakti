<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?php echo base_url('public/backend/assets/croper/cropper.css') ?>" rel="stylesheet" />
    <link href="<?php echo base_url('public/backend/assets/libs/dropzone/min/dropzone.min.css') ?>" rel="stylesheet"
        type="text/css" />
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

                                    <div class="col-lg-6">
                                        <div>
                                            <div class="mb-3">
                                                <input name="id" id="id" hidden
                                                    value="<?php echo encrypt(session('id')) ?>">
                                                <label for="judul-berita" class="form-label">Menu</label>
                                                <select name="menu" dt="<?php echo $konten['id_menu'] ?>" id="menu"
                                                    class="form-select"></select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Jenis Konten</label>
                                                <select name="jenis" id="jenis" class="form-select">
                                                    <option>.:Pilih jenis:.</option>
                                                    <option <?php if ($konten['id_jenis'] == 1) {
                                                        echo "selected";
                                                    } ?>   value='1'>Menu</option>
                                                    <option <?php if ($konten['id_jenis'] == 2) {
                                                        echo "selected";
                                                    } ?> value='2'>Konten</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Judul</label>
                                                <input name="judul" id="judul" class="form-control" type="text"
                                                    value="<?php echo $konten['judul'] ?>" placeholder="Judul Berita..."
                                                    id="judul-berita">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mt-3 mt-lg-0">
                                            <div class="mb-3">
                                                <label for="tanggal-berita" class="form-label">Tanggal</label>
                                                <input class="form-control" type="date" name="tanggal" id="tanggal"
                                                    value="<?php echo $konten['tanggal_post'] ?>" id="tanggal-berita">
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
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Keyword</label>
                                                <input class="form-control" name="keywords" id="keywords" type="text"
                                                    value="<?php echo $konten['keywords'] ?>"
                                                    placeholder="Keyword Berita..." id="keyword-berita">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="keyword-berita" class="form-label">Konten</label>
                                            <div id="ckeditor-classic">
                                                <?php echo $konten['isi'] ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label">Thumnail</label><br />
                                            <label class="label custom-file-upload btn btn-info ml-3"
                                                data-toggle="tooltip" title="Upload gambar">
                                                <input type="file" class="d-none" id="file-input" name="image"
                                                    accept="image/*">
                                                Upload
                                            </label>
                                            <br />
                                            <img class="rounded" id="profile-img" width="160"
                                                src="<?php echo base_url('public/uploads/post_images/' . $konten['gambar']); ?>"
                                                alt="">
                                        </div>

                                        <!--     <div class="alert" role="alert"></div> -->


                                        <div class="modal fade" id="cropAvatarmodal" data-backdrop="static"
                                            data-keyboard="false" tabindex="-1" role="dialog"
                                            aria-labelledby="modalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalLabel">Crop the image</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="img-container">
                                                            <img id="uploadedAvatar" src="">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                        <button type="button" class="btn btn-primary"
                                                            id="crop">Crop</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <button id="crop_button" type="button"
                                            class="simpan btn btn-primary waves-effect btn-label waves-light"><i
                                                class="bx bx-save label-icon"></i> Simpan</button>
                                        <button type="button" disabled style="display:none;"
                                            class="loading btn btn-light waves-effect">
                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                            Loading
                                        </button>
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
<!-- ckeditor -->
<script
    src="<?php echo base_url('public/backend/assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') ?>"></script>

<!-- dropzone js -->
<script src="<?php echo base_url('public/backend/assets/libs/dropzone/min/dropzone.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/croper/cropper.js') ?>"></script>


<script type="text/javascript" defer>
    window.addEventListener('DOMContentLoaded', function () {
        var avatar = document.getElementById('profile-img');
        var image = document.getElementById('uploadedAvatar');
        var input = document.getElementById('file-input');
        var cropBtn = document.getElementById('crop');
        var save = document.getElementById('crop_button');

        var $modal = $('#cropAvatarmodal');
        var cropper;

        $('[data-toggle="tooltip"]').tooltip();

        input.addEventListener('change', function (e) {
            if (cropper) {
                cropper.destroy();
            }
            var files = e.target.files;
            var done = function (url) {
                console.log(input.value)
                image.src = url;
                $modal.modal('show');
            };

            if (files && files.length > 0) {
                let file = files[0];
                reader = new FileReader();
                reader.onload = function (e) {
                    done(reader.result);
                };
                reader.readAsDataURL(file);
            }
        });

        $modal.on('shown.bs.modal', function () {
            cropper = new Cropper(image, {
                aspectRatio: 16 / 9,
                viewMode: 2,
            });
        }).on('hidden.bs.modal', function () {
            // cropper.destroy();
            // cropper = null;
        });

        cropBtn.addEventListener('click', function () {
            var canvas;

            $modal.modal('hide');

            if (cropper) {
                canvas = cropper.getCroppedCanvas({
                    width: 160,
                    height: 90,
                });
                avatar.src = canvas.toDataURL();
            }
        });

        save.addEventListener('click', function () {
            if (cropper) {
                var filename = $('#file-input').val();
                var fileExt = filename.split('.').pop();
                if (fileExt == 'jpg') {
                    fileExt = 'jpeg';
                } else {
                    fileExt = fileExt;
                }
                cropper.getCroppedCanvas().toBlob((blob) => {
                    var formData = new FormData();
                    formData.append('gambar', blob);
                    formData.append('id_menu', $('#menu').val());
                    formData.append('id_jenis', $('#jenis').val());
                    formData.append('judul', $('#judul').val());
                    formData.append('isi', theEditor.getData());
                    formData.append('status', $('#stat').val());
                    formData.append('keywords', $('#keywords').val());
                    formData.append('tanggal_post', $('#tanggal').val());
                    formData.append('user_update', $('#id').val());
                    $.ajax("<?php echo base_url('/postpage/update/' . encrypt($konten['id'])) ?>", {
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
                                // window.location = "<?php echo base_url() ?>" + result['id'];
                                setTimeout(function () {
                                    window.location = result['id'];
                                }, 1500);
                            } else {
                                $(".loading").hide();
                                $(".simpan").show();
                                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                            }
                        },
                        error: function (result) {
                            console.log(result);
                        }
                    });
                }, 'image/' + fileExt, 0.9)
            } else {
                var formData = new FormData();
                formData.append('id_menu', $('#menu').val());
                formData.append('id_jenis', $('#jenis').val());
                formData.append('judul', $('#judul').val());
                formData.append('isi', theEditor.getData());
                formData.append('status', $('#stat').val());
                formData.append('keywords', $('#keywords').val());
                formData.append('tanggal_post', $('#tanggal').val());
                formData.append('user_update', $('#id').val());
                $.ajax("<?php echo base_url('/postpage/update/' . encrypt($konten['id'])) ?>", {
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
                            // window.location = "<?php echo base_url() ?>" + result['id'];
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
            }
        })

    });

    let theEditor;

    ClassicEditor
        .create(document.querySelector('#ckeditor-classic'))
        .then(editor => {
            editor.ui.view.editable.element.style.height = '200px';
            theEditor = editor; // Save for later use.
        })
        .catch(error => {
            console.error(error);
        });

    $.ajax({
        type: 'get',
        url: "<?php echo base_url('menu/content') ?>",
        dataType: 'Json',
        success: function (data) {
            var dt = $('#menu').attr('dt');
            var html = '<option>.:Pilih menu:.</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                if (dt == menu[i].id) {
                    selected = 'selected';
                } else {
                    selected = ''
                }
                html += "<option " + selected + " value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#menu').html(html);
        }
    });
</script>
</body>

</html>