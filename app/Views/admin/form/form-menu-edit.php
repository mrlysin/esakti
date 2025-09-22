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
                        <div class="card">
                            <div class="card-body p-4">
                                <div id="info"></div>
                                <form id="formmenu">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="judul-berita" class="form-label">Nama Menu</label>
                                                    <input required value="<?php echo $konten['nama'] ?>" name="nama"
                                                        id="nama" class="form-control" type="text"
                                                        placeholder="Nama Menu...">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="judul-berita" class="form-label">URL</label>
                                                    <input required value="<?php echo $konten['url'] ?>" name="url"
                                                        id="url" class="form-control" type="text"
                                                        placeholder="URL Menu...">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="judul-berita" class="form-label">No Urut</label>
                                                    <input required value="<?php echo $konten['urut'] ?>" name="urut"
                                                        id="urut" class="form-control" type="text"
                                                        placeholder="No Urut Menu...">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Konten</label>
                                                    <select name="konten" id="konten" class="form-select">
                                                        <option <?php if ($konten['content'] == 0) {
                                                            echo "selected";
                                                        } ?>   value="0">Tidak</option>
                                                        <option <?php if ($konten['content'] == 1) {
                                                            echo "selected";
                                                        } ?>   value="1">Ya</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mt-3 mt-lg-0">
                                                <div class="mb-3">
                                                    <label class="form-label">Parent</label>
                                                    <input hidden value="<?php echo $konten['parent'] ?>"
                                                        name="id_parent" id="id_parent">
                                                    <select required name="parent" id="parent"
                                                        class="form-select"></select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" id="stat" class="form-select">
                                                        <option <?php if ($konten['status'] == 0) {
                                                            echo "selected";
                                                        } ?>   value="0">Draft</option>
                                                        <option <?php if ($konten['status'] == 1) {
                                                            echo "selected";
                                                        } ?>   value="1">Publish</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Tipe</label>
                                                    <select name="tipe" id="tipe" class="form-select">
                                                        <option <?php if ($konten['tipe'] == 0) {
                                                            echo "selected";
                                                        } ?> value="0">Self</option>
                                                        <option <?php if ($konten['tipe'] == 1) {
                                                            echo "selected";
                                                        } ?> value="1">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <button type="submit"
                                                class="save btn btn-primary waves-effect btn-label waves-light"><i
                                                    class="bx bx-save label-icon"></i> Simpan</button>
                                            <button type="button" disabled style="display:none;"
                                                class="loading btn btn-light waves-effect">
                                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                                Loading...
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

<script>
    $.ajax({
        type: 'get',
        url: "<?php echo base_url('menu/list') ?>",
        dataType: 'Json',
        success: function (data) {
            if ($('#id_parent').val() == 0) {
                sel = 'selected';
            } else {
                sel = '';
            }
            var html = '<option>.:Pilih menu:.</option><option ' + sel + ' value="0">No Parent</option>';
            var i;
            var menu = data['data'];
            for (i = 0; i < menu.length; i++) {
                if ($('#id_parent').val() == menu[i].id) {
                    s = 'selected';
                } else {
                    s = '';
                }
                html += "<option " + s + " value=" + menu[i].id + ">" + menu[i].nama + "</option>";
            }
            $('#parent').html(html);
        }
    });

    $("form#formmenu").submit(function (e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('menu/' . encrypt($konten['id'])) ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $(".loading").show();
                $(".save").hide();
            },
            success: function (data) {
                // alert(data['notif'])
                if (data['status'] == 200) {
                    // alert(data['telo'])
                    $('#info').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                    setTimeout(function () {
                        window.location.href = data['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".save").show();
                    $('#info').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                }
            }
        });
    });
</script>



</body>

</html>