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
                                                <label for="nama" class="form-label">Nama</label>
                                                <input class="form-control" type="text" value="<?php echo $konten['nama'] ?>" placeholder="Nama..." id="nama" name="nama">
                                                <input type="hidden" value="1" id="id_kategori" name="id_kategori">
                                                <input name="id" id="id" hidden value="<?php echo encrypt(session('id')) ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                <input class="form-control" value="<?php echo $konten['keterangan'] ?>" type="text" name="keterangan" placeholder="Keterangan..." id="keterangan">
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
                                        <div class="mt-3 mt-lg-0">
                                            <div class="mb-3">
                                                <label for="tanggal-berita" class="form-label">Gambar</label><br />
                                                <label class="label custom-file-upload btn btn-info ml-3" data-toggle="tooltip" title="Upload gambar">
                                                    <input type="file" class="d-none" id="file-input" name="image" accept="image/*">
                                                    Upload
                                                </label>
                                                <br />
                                                <img style="width: 50%;" class="rounded" id="profile-img" src="<?php echo base_url('public/uploads/images/' . $konten['gambar']); ?>" alt="">

                                                <div class="modal fade" id="cropAvatarmodal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="modalLabel">Crop the image
                                                                </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="img-container">
                                                                    <img id="uploadedAvatar" src="">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="button" class="btn btn-primary" id="crop">Crop</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-12">
                                        <button id="crop_button" type="button" class="btn btn-primary waves-effect waves-light">Simpan</button>
                                    </div> -->
                                    <div class="col-lg-12">
                                        <button id="crop_button" type="button" class="simpan btn btn-primary waves-effect btn-label waves-light"><i class="bx bx-save label-icon"></i> Simpan</button>
                                        <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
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

<script src="<?php echo base_url('public/backend/assets/croper/cropper.js') ?>"></script>

<!-- <script src="public/backend/assets/js/app.js"></script> -->
<!-- ckeditor -->
<!-- <script src="public/backend/assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script> -->

<!-- init js -->
<!-- <script src="public/backend/assets/js/pages/form-editor.init.js"></script> -->

<!-- dropzone js -->
<!-- <script src="public/backend/assets/libs/dropzone/min/dropzone.min.js"></script> -->

<script>
    window.addEventListener('DOMContentLoaded', function() {
        var avatar = document.getElementById('profile-img');
        var image = document.getElementById('uploadedAvatar');
        var input = document.getElementById('file-input');
        var cropBtn = document.getElementById('crop');
        var save = document.getElementById('crop_button');

        var $modal = $('#cropAvatarmodal');
        var cropper;

        $('[data-toggle="tooltip"]').tooltip();

        input.addEventListener('change', function(e) {
            if (cropper) {
                cropper.destroy();
            }
            var files = e.target.files;
            var done = function(url) {
                console.log(input.value)
                image.src = url;
                $modal.modal('show');
            };

            if (files && files.length > 0) {
                let file = files[0];
                reader = new FileReader();
                reader.onload = function(e) {
                    done(reader.result);
                };
                reader.readAsDataURL(file);
            }
        });

        $modal.on('shown.bs.modal', function() {
            cropper = new Cropper(image, {
                aspectRatio: 16 / 9,
                viewMode: 2,
            });
        }).on('hidden.bs.modal', function() {
            // cropper.destroy();
            // cropper = null;
        });

        cropBtn.addEventListener('click', function() {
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

        save.addEventListener('click', function() {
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
                    formData.append('id_kategori', $('#id_kategori').val());
                    formData.append('nama', $('#nama').val());
                    formData.append('keterangan', $('#keterangan').val());
                    formData.append('status', $('#stat').val());
                    formData.append('user_update', $('#id').val());
                    $.ajax("<?php echo base_url('/galeri/update/' . encrypt($konten['id'])) ?>", {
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
                                $(".loading").hide();
                                $(".simpan").show();
                                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                            }
                        },
                        error: function(result) {
                            console.log(result);
                        }
                    });
                }, 'image/' + fileExt, 0.9)
            } else {
                var formData = new FormData();
                formData.append('id_kategori', $('#id_kategori').val());
                formData.append('nama', $('#nama').val());
                formData.append('keterangan', $('#keterangan').val());
                formData.append('status', $('#stat').val());
                formData.append('user_update', $('#id').val());
                $.ajax("<?php echo base_url('/galeri/update/' . encrypt($konten['id'])) ?>", {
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

    });
</script>

</body>

</html>