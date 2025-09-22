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
                    <div class="col-12">
                        <div id="notif"></div>
                        <div class="card">
                            <div class="card-body p-4">
                                <form id="formmenu">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-visi" class="form-label">Visi</label>
                                                <textarea name="visi" class="form-control ckeditor-classic" id="visi"><?php echo $visimisi['visi'] ?></textarea>
                                                <input name="user_buat" id="user_buat" hidden value="<?php echo encrypt(session('id')) ?>">
                                                <input name="id" id="id" hidden value="<?php echo encrypt($visimisi['id']) ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Misi</label>
                                                <textarea name="misi" class="form-control ckeditor-classic2" id="misi"><?php echo $visimisi['misi'] ?></textarea>

                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <button id="crop_button" type="submit" class="simpan btn btn-primary waves-effect btn-label waves-light"><i class="bx bx-save label-icon"></i> Simpan</button>
                                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                                Loading
                                            </button>
                                            <!-- <button id="crop_button" type="button" class="btn btn-primary waves-effect waves-light">Simpan</button> -->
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

<script src="<?php echo base_url('public/backend/assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') ?>"></script>

<?= $this->include('layout/backend/vendor-scripts') ?>

<script>
    let theEditor;

    ClassicEditor
        .create(document.querySelector('.ckeditor-classic'))
        .then(editor => {
            editor.ui.view.editable.element.style.height = '200px';
            theEditor = editor; // Save for later use.
        })
        .catch(error => {
            console.error(error);
        });

    let theEditor2;

    ClassicEditor
        .create(document.querySelector('.ckeditor-classic2'))
        .then(editor => {
            editor.ui.view.editable.element.style.height = '200px';
            theEditor2 = editor; // Save for later use.
        })
        .catch(error => {
            console.error(error);
        });



    $("form#formmenu").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('visimisi/create') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(data) {
                // alert(data)
                // alert(data['notif'])
                if (data['status'] == 200) {
                    // alert(data['telo'])
                    $('#info').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                    setTimeout(function() {
                        window.location.href = data['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $('#info').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                }
            }
        });
    });
</script>

</body>

</html>