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
                                                <input class="form-control" type="text" placeholder="Nama..." id="nama" name="nama">
                                                <input name="id" id="id" hidden value="<?php echo encrypt(session('id')) ?>">
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div>
                                            <div class="mb-3">
                                                <label for="urut" class="form-label">Urutan</label>
                                                <input class="form-control" type="text" name="urut" placeholder="Urutan..." id="urut">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-12">
                                        <button id="crop_button" type="button" class="btn btn-primary waves-effect waves-light">Simpan</button>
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
    save.addEventListener('click', function() {
        var formData = new FormData();
        formData.append('urut', $('#urut').val());
        formData.append('nama', $('#nama').val());
        $.ajax("<?php echo base_url('/ppid/addkategori') ?>", {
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

    })
</script>

</body>

</html>