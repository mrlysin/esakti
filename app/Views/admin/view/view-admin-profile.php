<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?php echo base_url('public/backend/assets/croper/cropper.css') ?>" rel="stylesheet" />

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
                    <div class="col-lg-12">
                        <div id="info"></div>
                    </div>
                    <div class="col-xl-4 col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm order-2 order-sm-1">
                                        <div class="d-flex align-items-start mt-3 mt-sm-0">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-xl me-3">
                                                    <img src="<?php echo base_url('public/uploads/users/' . $user['foto']) ?>" alt="" class="img-fluid rounded-circle d-block">
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div>
                                                    <h5 class="font-size-16 mb-1">
                                                        <?php echo $user['nama'] ?>
                                                    </h5>
                                                    <p class="text-muted font-size-13">
                                                        <?php echo $user['user_name'] ?>
                                                    </p>

                                                    <div class="d-flex flex-wrap align-items-start gap-2 gap-lg-3 text-muted font-size-13">
                                                        <div><i class="mdi mdi-circle-medium me-1 text-success align-middle"></i>
                                                            <?php echo $user['email'] ?>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 pt-3">
                                    <label class="form-label">Upload Foto</label>
                                    <input type="file" class="form-control" id="file-input" name="image" accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8 col-lg-8">
                        <div id="info"></div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Edit Profile</h5>
                            </div>
                            <div class="card-body">

                                <form id="user">
                                    <div class="mb-3">
                                        <label for="nama-profile" class="form-label">Nama</label>
                                        <input name="nama" id="nama" class="form-control" type="text" value="<?php echo $user['nama'] ?>" placeholder="Nama.." id="nama-profile">
                                        <input type="hidden" name="uid" value="<?php echo encrypt($user['id']) ?>" id="uid">
                                    </div>

                                    <div class="mb-3">
                                        <label for="email-profile" class="form-label">Email</label>
                                        <input name="email" id="email" value="<?php echo $user['email'] ?>" class="form-control" type="text" placeholder="Email.." id="email-profile">
                                    </div>

                                    <div class="mb-3">
                                        <label for="username-profile" class="form-label">Username</label>
                                        <input name="username" id="username" value="<?php echo $user['user_name'] ?>" class="form-control" type="text" placeholder="Username.." id="username-profile">
                                    </div>

                                    <div class="mb-3">
                                        <button type="button" class="btn btn-danger btn-sm float-end" data-bs-toggle="modal" data-bs-target="#resetpassword">Reset
                                            Password?</button>
                                    </div>

                                    <div class="mb-3">
                                        <button type="submit" class="save btn btn-primary waves-effect btn-label waves-light"><i class="bx bx-save label-icon"></i> Simpan</button>
                                        <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                                            Loading...
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cropAvatarmodal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Profile Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="img-container">
                        <img id="uploadedAvatar" src="">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="crop">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- End Page-content -->
    <div class="modal fade" id="resetpassword" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formreset">
                    <div class="modal-body">
                        <div id="infopas"></div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Password anda</label>
                            <div class="input-group auth-pass-inputgroup">
                                <input type="password" class="form-control" id="oldpassword" name="oldpassword">
                                <button class="password-addon btn btn-light shadow-none ms-0" type="button"><i class="mdi mdi-eye-outline"></i></button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Password baru</label>
                            <div class="input-group auth-pass-inputgroup">
                                <input type="password" class="form-control" id="password" name="password">
                                <button class="password-addon btn btn-light shadow-none ms-0" type="button"><i class="mdi mdi-eye-outline"></i></button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Ulangi password baru</label>
                            <div class="input-group auth-pass-inputgroup">
                                <input type="password" class="form-control" id="re-password" name="re-password">
                                <button class="password-addon btn btn-light shadow-none ms-0" type="button"><i class="mdi mdi-eye-outline"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="save-res btn btn-primary">Simpan</button>
                        <button type="button" disabled style="display:none;" class="loading-res btn btn-primary">
                            <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?= $this->include('layout/backend/footer') ?>
</div>
<!-- end main content-->
</div>
<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

<script src="<?php echo base_url('public/backend/assets/croper/cropper.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/js/pages/profil.init.js') ?>"></script>

</body>

</html>