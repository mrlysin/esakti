<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?php echo base_url('public/backend/assets/croper/cropper.css') ?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo base_url('public/backend/assets/libs/glightbox/css/glightbox.min.css') ?>">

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
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="">

                                    <div class="text-center mb-3">
                                        <h4>
                                            <?php echo $konten['nama'] ?>
                                        </h4>
                                    </div>
                                    <div class="mb-4">
                                        <img src="<?php echo base_url('/public/uploads/images/' . $konten['gambar']); ?>" alt="" class="img-thumbnail mx-auto d-block">
                                    </div>
                                    <div class="text-center">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div>
                                                    <h6 class="mb-2">Menu</h6>
                                                    <p class="text-muted font-size-15">
                                                        <?php echo $konten['status'] ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="mt-4 mt-sm-0">
                                                    <h6 class="mb-2">Tanggal</h6>
                                                    <p class="text-muted font-size-15">
                                                        <?php echo Tgl_Indo($konten['tanggal']) ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="mt-4 mt-sm-0">
                                                    <h6 class="mb-2">Penulis</h6>
                                                    <p class="text-muted font-size-15">
                                                        <?php echo $konten['user'] ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>

                                    <div class="mt-4">
                                        <?php echo $konten['keterangan'] ?>
                                    </div>
                                    <div class="card mt-5">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h5 class="card-title">Tambahkan Foto</h5>
                                                    <p class="card-title-desc">Tambahkan lebih banyak foto untuk
                                                        kegiatan</p>
                                                </div>

                                                <div>
                                                    <!-- <label for="tanggal-berita" class="form-label">Tambah foto</label><br /> -->
                                                    <label class="label custom-file-upload btn btn-info ml-3" data-toggle="tooltip" title="Upload gambar">
                                                        <input type="file" class="d-none" id="file-input" name="image" accept="image/*"><i class="bx bx-upload me-1"></i>
                                                        Upload
                                                    </label>
                                                    <label class=" btn btn-danger ml-3" data-toggle="tooltip" title="Edit gambar">
                                                        <input id="del" class="d-none"><i class="bx bx-collection"></i>

                                                    </label>
                                                    <br />
                                                    <input type="hidden" id="galeri" name="galeri" value="<?php echo encrypt($konten['id']) ?>">
                                                    <input name="id" id="id" type="hidden" value="<?php echo encrypt(session('id')) ?>">
                                                    <!-- <img class="rounded" id="profile-img" src="" alt=""> -->

                                                    <div class="modal fade" id="cropAvatarmodal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="modalLabel">Crop the
                                                                        image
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
                                        <div class="card-body">
                                            <div class="row">
                                                <!-- //REVIEW - Image ukuranya beda ketika crop kecil -->
                                                <?php
                                                foreach ($detail as $det) { ?>
                                                    <div class="col-lg-4">
                                                        <div class="card">
                                                            <a href="<?php echo base_url('/public/uploads/images/' . $det['gambar']); ?>" class="image-popup">
                                                                <img src="<?php echo base_url('/public/uploads/images/' . $det['gambar']); ?>" class="img-fluid" alt="work-thumbnail">
                                                            </a>

                                                            <div class="card-img-overlay overlay" style="display: none;">
                                                                <button type="button" url="<?= base_url('/galeri/deleteimage/' . encrypt($det['id']) . '/' . encrypt($konten['id'])); ?>" class="hapusfile btn btn-danger waves-effect waves-light">
                                                                    <i class="bx bx-trash font-size-16 align-middle"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <!-- end card body -->
                                    </div>

                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                    <!-- end col -->

                    <div class="col-lg-4 ">
                        <div class="row">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <a href="<?= base_url('/form-galeri'); ?>" class="btn btn-primary" style="width: 32%;"><i class="bx bx-plus me-1"></i>Tambah</a>
                                        <a href="<?= base_url('/form-galeri-edit/' . encrypt($konten['id'])); ?>" class="btn btn-success" style="width: 32%;"><i class="bx bx-edit me-1"></i>Edit</a>
                                        <button class="btn btn-danger" url="<?= base_url('/galeri/delete/' . encrypt($konten['id'])); ?>" type="button" class="btn btn-primary btn-sm waves-effect waves-light" id="hapus" style="width: 32%;"><i class="bx bx-trash me-1"></i>Hapus</button>
                                    </div>


                                    <div class="search-box">
                                        <h5 class="mb-3">Cari Album</h5>
                                        <div class="position-relative px-2">
                                            <form method='get' action="<?php echo base_url('view-admin-berita') ?>" id="searchForm">
                                                <input type="text" name='search' class="form-control rounded bg-light border-light" placeholder="Search...">
                                                <i class="mdi mdi-magnify search-icon"></i>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <h5 class="mb-3">Dilihat</h5>
                                        <ul class="list-unstyled fw-medium px-2">
                                            <li>
                                                <a href="javascript: void(0);" class="text-body pb-3 d-block border-bottom">
                                                    Hari ini
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill ms-1 float-end font-size-12">
                                                        <?php echo $viewer->day; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);" class="text-body py-3 d-block border-bottom">
                                                    Bulan ini
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->month; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);" class="text-body py-3 d-block border-bottom">
                                                    Tahun ini
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->year; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);" class="text-body py-3 d-block border-bottom">
                                                    Total
                                                    <span class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->total; ?>
                                                    </span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div> <!-- end card -->
                        </div>
                    </div>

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
    <!-- glightbox js -->
    <script src="<?php echo base_url('public/backend/assets/libs/glightbox/js/glightbox.min.js') ?>"></script>

    <!-- lightbox init -->
    <script src="<?php echo base_url('public/backend/assets/js/pages/lightbox.init.js') ?>"></script>
    <?= $this->include('layout/backend/vendor-scripts') ?>
    <script src="<?php echo base_url('public/backend/assets/croper/cropper.js') ?>"></script>


    <script>
        var del = document.getElementById('del');
        var overlay = $(".overlay");

        del.addEventListener('click', toggleOverlay);

        function toggleOverlay() {
            overlay.toggle();
        }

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
                $modal.modal('hide');
                if (cropper) {
                    cropper.getCroppedCanvas().toBlob(function(blob) {
                        var formData = new FormData();
                        formData.append('gambar', blob);
                        formData.append('id_galeri', $('#galeri').val());
                        formData.append('user_buat', $('#id').val());
                        $.ajax("<?php echo base_url('/galeri/addimage') ?>", {
                            method: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(result) {
                                console.log(result);
                                if (result['status'] == 200) {
                                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                                    window.location = result['id'];
                                } else {
                                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                                }
                            },
                            error: function(result) {
                                console.log(result);
                            }
                        });
                    })
                } else {
                    var formData = new FormData();
                    formData.append('id_galeri', $('#galeri').val());
                    formData.append('user_buat', $('#id').val());
                    $.ajax("<?php echo base_url('/galeri/addimage') ?>", {
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(result) {
                            console.log(result);
                            if (result['status'] == 200) {
                                $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                                window.location = result['id'];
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