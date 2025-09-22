<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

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
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="">
                                    <div class="text-center mb-3">
                                        <h4>
                                            <?php echo $konten['judul'] ?>
                                        </h4>
                                    </div>
                                    <div class="mb-4">
                                        <img width="100%"
                                            src="<?php echo base_url('/public/uploads/post_images/' . $konten['gambar']); ?>"
                                            alt="" class="img-thumbnail mx-auto d-block">
                                    </div>
                                    <div class="text-center">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div>
                                                    <h6 class="mb-2">Menu</h6>
                                                    <p class="text-muted font-size-15">
                                                        <?php echo $konten['menu'] ?>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="mt-4 mt-sm-0">
                                                    <h6 class="mb-2">Tanggal</h6>
                                                    <p class="text-muted font-size-15">
                                                        <?php echo Tgl_Indo($konten['tanggal_post']) ?>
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
                                        <div class="text-muted font-size-14">
                                            <p>
                                                <?php echo $konten['isi'] ?>
                                            </p>

                                        </div>
                                    </div>

                                    <div id="notif"></div>

                                    <div class="card mt-5">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h5 class="card-title">Lampiran</h5>
                                                    <p class="card-title-desc">Tambahkan lampiran file PDF sesuai
                                                        kebutuhan.</p>
                                                </div>

                                                <div>
                                                    <button type="button"
                                                        class="btn btn-info btn-xs waves-effect waves-light"
                                                        data-bs-toggle="modal" data-bs-target="#cropAvatarmodal">
                                                        <i class="bx bx-upload me-1"></i>
                                                        Upload
                                                    </button>
                                                    <div class="modal fade" id="cropAvatarmodal" data-backdrop="static"
                                                        data-keyboard="false" tabindex="-1" role="dialog"
                                                        aria-labelledby="modalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-md" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="modalLabel">Upload file
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="img-container">
                                                                        <input type="hidden" id="id_post" name="id_post"
                                                                            value="<?php echo encrypt($konten['id']) ?>">
                                                                        <input name="id" id="id" type="hidden"
                                                                            value="<?php echo encrypt(session('id')) ?>">
                                                                        <label>Nama</label>
                                                                        <input type="lext" class="form-control"
                                                                            id="nama" name="nama">
                                                                        <label>File PDF Max 5mb</label>
                                                                        <input type="file" class="form-control"
                                                                            id="file" name="file"
                                                                            accept="application/pdf">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="button" class="btn btn-primary"
                                                                        id="save"><i class="bx bx-save me-1"></i>
                                                                        Simpan</button>
                                                                    <button type="button" disabled
                                                                        class="loding btn btn-primary"
                                                                        style="display: none;">
                                                                        <i
                                                                            class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i>
                                                                        Menyimpan...</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="card-body">
                                            <ul class="ps-4">
                                                <?php
                                                if (empty($file)) {
                                                    echo "Tidak ada lampiran";
                                                } else {
                                                    foreach ($file as $f) {
                                                        echo '<li class="py-1">' .
                                                            $f['nama'] . ' ' .
                                                            '<button url="' . base_url('/postpage/deletefile/' . encrypt($f['id']) . '/' . encrypt($konten['id'])) . '" type="button" class="hapusfile btn btn-danger btn-sm waves-effect waves-light" id="hapusfile"><i class="bx bx-trash me-1"></i>Hapus</button>
                                                            <a type="button"
                                                                href="' . base_url('/view-berita-file/' . encrypt($f['id'])) . '"
                                                                class="btn btn-soft-light btn-sm w-xs waves-effect btn-label waves-light"><i
                                                                    class="bx bx-download label-icon"></i> Pdf</a>
                                                            ';
                                                    }
                                                }
                                                ?>
                                            </ul>

                                        </div> -->
                                        <div class="card-body">
                                            <?php if (!empty($file)): ?>
                                                <div class="table-responsive">
                                                    <table class="table align-middle mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Nama File</th>
                                                                <th>Lihat</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($file as $f): ?>
                                                                <tr>
                                                                    <td>
                                                                        <?= $f['nama'] ?>
                                                                    </td>
                                                                    <td>
                                                                        <a type="button"
                                                                            href="<?= base_url('/view-berita-file/' . encrypt($f['id'])) ?>"
                                                                            class="btn btn-soft-light btn-sm w-xs waves-effect btn-label waves-light"><i
                                                                                class="bx bx-download label-icon"></i> Pdf</a>
                                                                    </td>
                                                                    <td>
                                                                        <button
                                                                            url="<?= base_url('/postpage/deletefile/' . encrypt($f['id']) . '/' . encrypt($konten['id'])) ?>"
                                                                            type="button"
                                                                            class="hapusfile btn btn-danger btn-sm waves-effect waves-light"
                                                                            id="hapusfile"><i
                                                                                class="bx bx-trash me-1"></i>Hapus</button>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <p>Tidak ada lampiran</p>
                                            <?php endif; ?>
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
                                        <a href="<?= base_url('/form-berita'); ?>" class="btn btn-primary"
                                            style="width: 32%;"><i class="bx bx-plus me-1"></i>Tambah</a>
                                        <a href="<?= base_url('/form-berita-edit/' . encrypt($konten['id'])); ?>"
                                            class="btn btn-success" style="width: 32%;"><i
                                                class="bx bx-edit me-1"></i>Edit</a>
                                        <button class="btn btn-danger"
                                            url="<?= base_url('/postpage/delete/' . encrypt($konten['id'])); ?>"
                                            type="button" class="btn btn-primary btn-sm waves-effect waves-light"
                                            id="hapus" style="width: 32%;"><i
                                                class="bx bx-trash me-1"></i>Hapus</button>
                                    </div>
                                    <div class="search-box">
                                        <h5 class="mb-3">Cari Berita</h5>
                                        <div class="position-relative px-2">
                                            <form method='get' action="<?php echo base_url('view-admin-berita') ?>"
                                                id="searchForm">
                                                <input type="text" name='search'
                                                    class="form-control rounded bg-light border-light"
                                                    placeholder="Search...">
                                                <i class="mdi mdi-magnify search-icon"></i>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <h5 class="mb-3">Keywords</h5>
                                        <div class="px-2">
                                            <?php
                                            $keywords = $konten['keywords'];
                                            $keywordsArray = explode(', ', $keywords);

                                            foreach ($keywordsArray as $keyword) {
                                                echo '<a href="#" class="font-size-17"><span class="badge bg-primary-subtle text-primary">' . $keyword . '</span></a> ';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <h5 class="mb-3">Dilihat</h5>
                                        <ul class="list-unstyled fw-medium px-2">
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body pb-3 d-block border-bottom">
                                                    Hari ini
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill ms-1 float-end font-size-12">
                                                        <?php echo $viewer->day; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body py-3 d-block border-bottom">
                                                    Bulan ini
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->month; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body py-3 d-block border-bottom">
                                                    Tahun ini
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
                                                        <?php echo $viewer->year; ?>
                                                    </span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript: void(0);"
                                                    class="text-body py-3 d-block border-bottom">
                                                    Total
                                                    <span
                                                        class="badge bg-primary-subtle text-primary rounded-pill float-end ms-1 font-size-12">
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

    <?= $this->include('layout/backend/vendor-scripts') ?>

    <script type="text/javascript">
        var save = document.getElementById('save');

        save.addEventListener('click', function () {
            $(".loding").show();
            $("#save").hide();
            var formData = new FormData();
            file = $('#file')[0].files[0];

            if (file) {
                formData.append('file', file);
                formData.append('id_post', $('#id_post').val());
                formData.append('nama', $('#nama').val());
                formData.append('user_buat', $('#id').val());
                $.ajax("<?php echo base_url('/postpage/addfile') ?>", {
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (result) {
                        console.log(result);
                        if (result['status'] == 200) {
                            $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                            window.location = result['id'];
                        } else {
                            $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                            $("#cropAvatarmodal").modal('hide');
                            $(".loding").hide();
                            $("#save").show();
                        }
                    },
                    error: function (result) {
                        console.log(result);
                    }
                });

            } else {
                var formData = new FormData();
                formData.append('id_post', $('#id_post').val());
                formData.append('nama', $('#nama').val());
                formData.append('user_buat', $('#id').val());
                $.ajax("<?php echo base_url('/postpage/addfile') ?>", {
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (result) {
                        console.log(result);
                        if (result['status'] == 200) {
                            $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                            $("#cropAvatarmodal").modal('hide');
                            $(".loding").hide();
                            $("#save").show();
                        } else {
                            $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                            $("#cropAvatarmodal").modal('hide');
                            $(".loding").hide();
                            $("#save").show();
                        }
                    },
                    error: function (result) {
                        console.log(result);
                    }
                });
            }
        })
    </script>

    </body>

    </html>