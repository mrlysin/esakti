<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>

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
                                                    <input name="id" id="id" hidden
                                                        value="<?php echo encrypt(session('id')) ?>">
                                                    <label for="kategori" class="form-label">Kategori</label>
                                                    <select name="kategori" dt="<?php echo $konten['id_kategori'] ?>"
                                                        id="kategori" class="form-select"></select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="judul-berita" class="form-label">Status</label>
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
                                        <div class="col-lg-12">
                                            <div class="mt-3 mt-lg-0">
                                                <div class="mb-3">
                                                    <label for="judul" class="form-label">Judul</label>
                                                    <input name="judul" id="judul" class="form-control" type="text"
                                                        value="<?= $konten['judul'] ?>" placeholder="Judul...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mt-3 mt-lg-0">
                                                <div class="mb-3">
                                                    <label for="judul-berita" class="form-label">Uraian</label>
                                                    <textarea name="uraian" class="form-control ckeditor-classic"
                                                        id="uraian"><?= $konten['uraian'] ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <button id="simpan" type="submit"
                                                class="simpan btn btn-primary waves-effect btn-label waves-light">
                                                <i class="bx bx-save label-icon"></i> Simpan
                                            </button>
                                            <button type="button" disabled style="display:none;"
                                                class="loading btn btn-light waves-effect">
                                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                                Loading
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

<script
    src="<?php echo base_url('public/backend/assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') ?>"></script>

<?= $this->include('layout/backend/vendor-scripts') ?>

<script src="<?php echo base_url('public/backend/assets/js/app.js') ?>"></script>


<script type="text/javascript">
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

    $("form#aduan").submit(function (e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('sdm/update/' . encrypt($konten['id'])) ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function (result) {
                if (result['status'] == 200) {
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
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
                $(".loading").hide();
                $(".simpan").show();
                console.log(result);
            }
        });
    });

    $.ajax({
        type: 'get',
        url: "<?php echo base_url('sdm/kategori') ?>",
        dataType: 'Json',
        success: function (data) {
            var dt = $('#kategori').attr('dt');
            var html = '<option>.:Pilih Kategori:.</option>';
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
            $('#kategori').html(html);
        }
    });
</script>

</body>

</html>