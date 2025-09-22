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
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="nama-konfigurasi" class="form-label">Nama OPD</label>
                                                    <input type="hidden" name="idu" id="idu" value="<?php echo session('id') ?>">
                                                    <input name="nama" id="nama" value="<?php echo $konfig['nama'] ?>" class="form-control" type="text" placeholder="Nama OPD..." id="nama-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="singkatan-konfigurasi" class="form-label">Singkatan</label>
                                                    <input name="singkatan" value="<?php echo $konfig['singkatan'] ?>" id="singkatan" class="form-control" type="text" placeholder="Singkatan OPD..." id="singkatan-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="motto-konfigurasi" class="form-label">Motto</label>
                                                    <input name="moto" id="moto" value="<?php echo $konfig['moto'] ?>" class="form-control" type="text" placeholder="Motto OPD..." id="nama-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="email-konfigurasi" class="form-label">Email</label>
                                                    <input name="email" id="email" value="<?php echo $konfig['email'] ?>" class="form-control" type="email" placeholder="Email OPD..." id="email-konfigurasi">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Keterangan</label>
                                                <textarea name="keterangan" class="form-control" id="keterangan"><?php echo $konfig['keterangan'] ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Alamat</label>
                                                <textarea name="alamat" class="form-control" id="alamat"><?php echo $konfig['alamat'] ?></textarea>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="telepon-konfigurasi" class="form-label">Telepon</label>
                                                    <input name="telepon" id="telepon" value="<?php echo $konfig['telepon'] ?>" class="form-control" type="text" placeholder="Telepon OPD..." id="telepon-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="hp-konfigurasi" class="form-label">HP</label>
                                                    <input name="hp" id="hp" value="<?php echo $konfig['hp'] ?>" class="form-control" type="text" placeholder="https://wa.me/" id="hp-konfigurasi">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="fax-konfigurasi" class="form-label">Fax</label>
                                                    <input name="fax" id="fax" value="<?php echo $konfig['fax'] ?>" class="form-control" type="text" placeholder="Fax OPD..." id="fax-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="email-konfigurasi" class="form-label">Facebook</label>
                                                    <input name="facebook" id="facebook" value="<?php echo $konfig['facebook'] ?>" class="form-control" type="text" placeholder="Facebook OPD..." id="email-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="website-konfigurasi" class="form-label">Twitter</label>
                                                    <input name="twitter" id="twitter" value="<?php echo $konfig['twitter'] ?>" class="form-control" type="text" placeholder="Twitter OPD..." id="website-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div>
                                                <div class="mb-3">
                                                    <label for="email-konfigurasi" class="form-label">Instagram</label>
                                                    <input name="instagram" id="instagram" value="<?php echo $konfig['instagram'] ?>" class="form-control" type="text" placeholder="Instagram OPD..." id="email-konfigurasi">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Modul SEO Keyword</label>
                                                <textarea name="keywords" class="form-control" id="keywords"><?php echo $konfig['keywords'] ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label for="keyword-berita" class="form-label">Google Maps</label>
                                                <textarea name="google_map" class="form-control" id="google_map"><?php echo $konfig['google_map'] ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title">Markers</h4>
                                                    <p class="card-title-desc">Tampilan di google map</p>
                                                </div>
                                                <div class="card-body">
                                                    <?php echo $konfig['google_map'] ?>
                                                </div>
                                            </div>
                                        </div> <!-- end col -->
                                        <div class="col-lg-12">
                                            <button id="crop_button" type="submit" class="simpan btn btn-primary waves-effect btn-label waves-light"><i class="bx bx-save label-icon"></i> Simpan</button>
                                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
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

<?= $this->include('layout/backend/vendor-scripts') ?>

<script src="<?php echo base_url('public/backend/assets/js/app.js') ?>"></script>

<script>
    $("form#formmenu").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('konfigurasi/update/' . encrypt($konfig['id'])) ?>",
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