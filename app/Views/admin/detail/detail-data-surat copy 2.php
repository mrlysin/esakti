<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>
    <link href="<?= base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- <link href="<?= base_url('public/backend/assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" /> -->
    <!-- choices css -->
    <!-- <link href="<?= base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" /> -->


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
                <?php
                // print_r($detail_surat);
                ?>
                <div class="row">
                    <div class="col-12">
                        <!-- Left sidebar -->

                        <div class="card">

                            <div class="card-body">

                                <div class="invoice-title">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="mb-4">
                                                <div class="d-flex align-items-center">
                                                    <i class="mdi mdi-home-city-outline" style="font-size: 1.5rem;"></i>
                                                    <span class="logo-txt ms-2">
                                                        <?php echo $detail_surat['instansi']; ?>
                                                        <?php if (!empty($detail_surat['namaopdluar'])) {
                                                            echo " :: " . $detail_surat['namaopdluar'];
                                                        } ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div class="mb-4">
                                                <button type="button" class="btn 
                                                    <?= $detail_surat['verif'] == 0
                                                        ? 'btn-info'
                                                        : ($detail_surat['verif'] == 1
                                                            ? 'btn-primary'
                                                            : ($detail_surat['verif'] == 2
                                                                ? 'btn-light'
                                                                : ($detail_surat['verif'] == 3
                                                                    ? 'btn-success'
                                                                    : ($detail_surat['verif'] == 4
                                                                        ? 'btn-warning'
                                                                        : 'btn-danger'))))
                                                    ?>  waves-effect btn-label waves-light">
                                                    <i class="
                                                        <?= $detail_surat['verif'] == 0
                                                            ? 'mdi mdi-send'
                                                            : ($detail_surat['verif'] == 1
                                                                ? 'mdi mdi-account-check'
                                                                : ($detail_surat['verif'] == 2
                                                                    ? 'mdi mdi-folder-open'
                                                                    : ($detail_surat['verif'] == 3
                                                                        ? 'mdi mdi-checkbox-marked-circle-outline'
                                                                        : ($detail_surat['verif'] == 4
                                                                            ? 'mdi mdi-pencil'
                                                                            : 'mdi mdi-alert'))))
                                                        ?> label-icon"></i>
                                                    <?= $detail_surat['verif'] == 0
                                                        ? "Sudah Dikirim Ke TA"
                                                        : ($detail_surat['verif'] == 1
                                                            ? "Sudah di Asman / Turun"
                                                            : ($detail_surat['verif'] == 3
                                                                ? "Selesai, Surat sudah diambil"
                                                                : ($detail_surat['verif'] == 2
                                                                    ? "Sudah di Disposisi"
                                                                    : ($detail_surat['verif'] == 4
                                                                        ? "Sedang Dikoreksi"
                                                                        : "-"))))
                                                    ?>
                                                </button>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-flex align-items-start">
                                        <div class="flex-grow-1">
                                            <p class="mb-1"><?php echo $detail_surat['hal']; ?></p>
                                            <p class="mb-1"><i class="mdi mdi-file-document align-middle me-1"></i> <?php echo $detail_surat['kategori']; ?></p>
                                            <p><i class="mdi mdi-clock-time-eight-outline align-middle me-1"></i> <?php echo HrTglWkt_Indo($detail_surat['create_date']); ?></p>
                                            <p><i class="mdi mdi-clock-time-eight-outline align-middle me-1"></i> <?php echo $detail_surat['nomor_agenda']; ?></p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div class="mb-4">
                                                <h4 class="float-end font-size-16"><?php echo $detail_surat['nomor']; ?></h4>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div>
                                            <h5 class="font-size-15">Tanggal Surat</h5>
                                            <p class="mb-1">
                                                <?php if ($detail_surat['tanggal_surat'] == '0000-00-00') {
                                                    echo "-";
                                                } else {
                                                    echo HrTgl_Indo($detail_surat['tanggal_surat']);
                                                }  ?>
                                            </p>

                                        </div>
                                        <div class="mt-4">
                                            <!-- <h5 class="font-size-15">Hal</h5>
                                            <p><?php echo $detail_surat['hal']; ?></p> -->
                                            <div>
                                                <h5 class="font-size-15">Disposisi</h5>
                                                <p>
                                                    <?= $detail_surat['disposisi'] ?: 'Belum atau tidak ada disposisi'; ?>
                                                </p>
                                            </div>
                                        </div>
                                        <!-- <div class="mt-4">
                                            <h5 class="font-size-15">Kategori</h5>
                                            <p><?php echo $detail_surat['kategori']; ?></p>
                                        </div> -->

                                    </div>
                                    <div class="col-sm-6">
                                        <!-- <div>
                                            <h5 class="font-size-15">Disposisi</h5>
                                            <p>
                                                <?= $detail_surat['disposisi'] ?: 'Belum atau tidak ada disposisi'; ?>
                                            </p>
                                        </div> -->
                                        <div>
                                            <h5 class="font-size-15">Disposisi Kepada</h5>
                                            <p>
                                                <?= $detail_surat['disposisike'] ?: '-'; ?> <br />
                                                <small class="text-muted"> Pada : <?= $detail_surat['tanggaldispo'] ?: '-'; ?></small>
                                            </p>
                                        </div>
                                        <div class="mt-4">
                                            <h5 class="font-size-15">Pengambil</h5>
                                            <p>
                                                <?= $detail_surat['diambiloleh'] ?: '-'; ?> | <small class="text-muted"> Pada : <?= $detail_surat['tanggalambil'] ?: '-'; ?></small>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-2">
                                <!-- <tr>
                                    <th scope="row">
                                        A warning message, with a function attached to the "Confirm"-button...
                                    </th>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" id="sa-warning">Click me</button>
                                    </td>
                                </tr> -->
                                <div>
                                    <div>
                                        <?php if (session('level') == 2 && $detail_surat['verif'] == 0): ?>
                                            <a href="<?php echo base_url('edit-data-surat/' . encrypt($detail_surat['id'])) ?>" title="Edit" class="btn btn-light waves-effect mt-4"><i class="mdi mdi-pencil me-1"></i> Edit</a>
                                            <a data-bs-toggle="modal" data-bs-target="#delete" type="button" title="Hapus" class="btn btn-danger waves-effect mt-4"><i class="mdi mdi-trash-can-outline me-1"></i> Delete</a>
                                            <!-- <a data-bs-toggle="modal" data-bs-target="#dispo" type="button" title="Disposisi" class="btn btn-primary waves-effect mt-4"><i class="mdi mdi-account me-1"></i> Disposisi</a> -->
                                        <?php elseif (session('level') == 3): ?>
                                            <a href="<?php echo base_url('edit-data-surat/' . encrypt($detail_surat['id'])) ?>" title="Edit" class="btn btn-light waves-effect mt-4"><i class="mdi mdi-pencil me-1"></i> Edit</a>
                                            <a data-bs-toggle="modal" data-bs-target="#delete" type="button" title="Hapus" class="btn btn-danger waves-effect mt-4"><i class="mdi mdi-trash-can-outline me-1"></i> Delete</a>
                                            <a data-bs-toggle="modal" data-bs-target="#dispo" type="button" title="Disposisi" class="btn btn-primary waves-effect mt-4"><i class="mdi mdi-account me-1"></i> Disposisi</a>
                                            <a data-bs-toggle="modal" data-bs-target="#selesai" type="button" title="Selesai" class="btn btn-info waves-effect mt-4"><i class="mdi mdi-account-arrow-right me-1"></i> Selesai</a>
                                        <?php elseif (session('level') == 4 && ($detail_surat['verif'] == 0 || $detail_surat['verif'] == 1 || $detail_surat['verif'] == 4)): ?>
                                            <a data-bs-toggle="modal" data-bs-target="#koreksi" type="button" title="Koreksi" class="btn btn-warning waves-effect mt-4"><i class="mdi mdi-pencil me-1"></i> Koreksi</a>
                                            <a data-bs-toggle="modal" data-bs-target="#verif" type="button" title="Verif" class="btn btn-success waves-effect mt-4"><i class="mdi mdi-check me-1"></i> Asman / Turun</a>
                                            <a data-bs-toggle="modal" data-bs-target="#tolak" type="button" title="Tolak" class="btn btn-light waves-effect mt-4"><i class="mdi mdi-close-circle me-1"></i> Batal Asman / Turun</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card -->

                    </div>
                    <!-- end Col -->

                </div>
                <!-- end row -->

            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <!-- Modal -->
        <div class="modal fade" id="tolak" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formtolak" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Batalkan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin membatalkan Asman / Turun Naskah ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <input type="hidden" class="form-control" value="Sudah dikirim" name="keterangan">
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-danger waves-effect btn-label waves-light">
                                <i class="bx bx-x label-icon"></i> Batal Asman / Turun
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end modal -->

        <!-- Modal -->
        <div class="modal fade" id="verif" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formverif" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Asman / Disposisi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin Asman / Naskah surat ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <input type="hidden" class="form-control" value="Sudah di Asman / Turun" name="keterangan">
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-success waves-effect btn-label waves-light">
                                <i class="bx bx-check label-icon"></i> Ya
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end modal -->

        <!-- Modal -->
        <div class="modal fade" id="koreksi" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formkoreksi" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Koreksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin Mengoreksi Naskah ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <input type="hidden" class="form-control" value="Sedang dikoreksi" name="keterangan">
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-warning waves-effect btn-label waves-light">
                                <i class="bx bx-check label-icon"></i> Ya
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end modal -->

        <!-- Modal -->
        <div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formdelete" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3 text-center">
                                    Apa anda yakin ingin menghapus Naskah ini?
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-danger waves-effect btn-label waves-light">
                                <i class="bx bx-trash label-icon"></i> Hapus
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="dispo" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formdispo" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Disposisi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3">
                                    <label for="disposisi" class="form-label">Disposisi</label>
                                    <textarea required class="form-control" name="disposisi"></textarea>
                                </div>
                                <!-- <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <label for="opd" class="form-label">Disposisi Kepada</label>
                                    <select class="form-control" name="opd[]" id="opd" multiple required placeholder="Cari opd...">
                                        <option value="">.:Pilih OPD:.</option>
                                    </select>
                                </div> -->
                                <!-- <div id="selected-opd" class="mb-2" style="font-weight: bold; color: #333;"></div>  -->
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                    <label for="opd" class="form-label">Disposisi Kepada</label>
                                    <select class="form-control" name="opd[]" id="opd" multiple required placeholder="Cari opd...">
                                        <option value="">.:Pilih OPD:.</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-primary waves-effect btn-label waves-light">
                                <i class="bx bx-save label-icon"></i> Simpan
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        ///NOTE
        <div class="modal fade" id="selesai" tabindex="-1" role="dialog" aria-labelledby="composemodalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formselesai" method="post" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title font-size-16" id="composemodalTitle">Selesai</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <div class="mb-3">
                                    <label for="pengambil" class="form-label">Pengambil</label>
                                    <input class="form-control" value="" name="pengambil" id="pengambil" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Foto Pengambil (via Webcam)</label>
                                    <div class="text-center">
                                        <video id="webcam" autoplay playsinline width="320" height="240" class="border rounded"></video>
                                        <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>
                                    </div>
                                    <div class="text-center mt-2">
                                        <button type="button" id="capture" class="btn btn-primary btn-sm">Ambil Foto</button>
                                        <button type="button" id="retake" class="btn btn-secondary btn-sm" style="display:none;">Ulangi</button>
                                    </div>
                                    <input type="hidden" name="webcam_image" id="webcam_image">
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" class="form-control" value="<?= encrypt($detail_surat['id']) ?>" name="id">
                                    <input type="hidden" class="form-control" value="<?= encrypt(session('id')) ?>" name="uid">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button id="simpan" type="submit" class="simpan btn btn-info waves-effect btn-label waves-light">
                                <i class="bx bx-save label-icon"></i> Simpan
                            </button>
                            <button type="button" disabled style="display:none;" class="loading btn btn-light waves-effect">
                                <i class="bx bx-hourglass bx-spin font-size-16 align-middle me-2"></i> Loading
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- end modal -->
        <?= $this->include('layout/backend/footer') ?>
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

<!--ckeditor js-->
<script src="<?php echo base_url('public/backend/assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
<!-- email editor init -->
<script src="<?php echo base_url('public/backend/assets/js/pages/email-editor.init.js') ?>"></script>

<script src="<?php echo base_url('public/backend/assets/js/app.js') ?>"></script>
<!-- choices js -->
<script src="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/scripts/choices.min.js') ?>"></script>
<!-- init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/form-advanced.init.js') ?>"></script>
<!-- Sweet Alerts js -->
<!-- <script src="<?php echo base_url('public/backend/assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script> -->

<!-- Sweet alert init js-->
<!-- <script src="<?php echo base_url('public/backend/assets/js/pages/sweetalert.init.js') ?>"></script> -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const captureButton = document.getElementById('capture');
        const retakeButton = document.getElementById('retake');
        const webcamImageInput = document.getElementById('webcam_image');
        let stream = null;

        // Fungsi untuk memulai webcam
        async function startWebcam() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: true
                });
                video.srcObject = stream;
                captureButton.style.display = 'block';
                retakeButton.style.display = 'none';
            } catch (err) {
                console.error('Error accessing webcam:', err);
                alert('Gagal mengakses webcam. Pastikan izin diberikan.');
            }
        }

        // Fungsi untuk menghentikan webcam
        function stopWebcam() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                video.srcObject = null;
            }
        }

        // Mulai webcam saat modal dibuka
        $('#selesai').on('shown.bs.modal', function() {
            startWebcam();
        });

        // Hentikan webcam saat modal ditutup
        $('#selesai').on('hidden.bs.modal', function() {
            stopWebcam();
            webcamImageInput.value = '';
            video.style.display = 'block';
            canvas.style.display = 'none';
            captureButton.style.display = 'block';
            retakeButton.style.display = 'none';
        });

        // Tangkap gambar dari webcam
        captureButton.addEventListener('click', function() {
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageData = canvas.toDataURL('image/jpeg');
            webcamImageInput.value = imageData;
            video.style.display = 'none';
            canvas.style.display = 'block';
            captureButton.style.display = 'none';
            retakeButton.style.display = 'block';
        });

        // Ambil ulang gambar
        retakeButton.addEventListener('click', function() {
            startWebcam();
            video.style.display = 'block';
            canvas.style.display = 'none';
            captureButton.style.display = 'block';
            retakeButton.style.display = 'none';
            webcamImageInput.value = '';
        });

        // Kirim form dengan AJAX
        $("form#formselesai").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: "<?= base_url('surat/selesai') ?>",
                type: 'POST',
                dataType: 'Json',
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".loading").show();
                    $(".simpan").hide();
                },
                success: function(result) {
                    if (result['status'] == 200) {
                        $("#selesai").modal('hide');
                        $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        setTimeout(function() {
                            window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                        }, 1500);
                    } else {
                        $(".loading").hide();
                        $(".simpan").show();
                        $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                },
                error: function(result) {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    console.log(result);
                }
            });
        });
    });
</script>

<script>
    $("form#formtolak").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/tolak') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];

                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#tolak").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formverif").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/verif') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#verif").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#verif").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formkoreksi").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/koreksi') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#verif").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#verif").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formdispo").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/disposisi') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                // console.log(result);
                if (result['status'] == 200) {
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#verif").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#verif").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formselesai").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/selesai') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#tolak").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location = '<?= base_url('detail-data-surat') ?>' + '/' + result['id'];
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#verif").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#verif").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });

    $("form#formdelete").submit(function(e) {
        e.preventDefault();
        var formData = new FormData($(this)[0]);
        $.ajax({
            url: "<?= base_url('surat/delete_surat') ?>",
            type: 'POST',
            dataType: 'Json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                $(".loading").show();
                $(".simpan").hide();
            },
            success: function(result) {
                if (result['status'] == 200) {
                    $("#delete").modal('hide');
                    $("#notif").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() {
                        window.location.href = '<?= base_url('view-admin-data-surat') ?>';
                    }, 1500);
                } else {
                    $(".loading").hide();
                    $(".simpan").show();
                    $("#delete").modal('hide');
                    $("#notif").html('<div class="alert alert-warning alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            },
            error: function(result) {
                $(".loading").hide();
                $(".simpan").show();
                $("#delete").modal('hide');
                $("#notif").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"> Koneksi ERROR <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                console.log(result);
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Choices.js
        var klasifikasiSelect = new Choices('#opd', {
            searchEnabled: true,
            searchPlaceholderValue: "Cari opd...",
            itemSelectText: 'Pilih',
            noResultsText: 'Tidak ada hasil yang ditemukan',
            removeItemButton: true,
            placeholder: true,
            placeholderValue: 'Cari opd...'
        });

        // AJAX request untuk mengambil data
        $.ajax({
            type: 'get',
            url: "<?php echo base_url('surat/opd') ?>",
            dataType: 'json',
            success: function(data) {
                var choices = [];
                data['data'].forEach(function(item) {
                    choices.push({
                        value: item.nama, // Nilai yang akan dikirim
                        label: item.nama // Teks yang ditampilkan
                    });
                });
                klasifikasiSelect.setChoices(choices, 'value', 'label', true);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching OPD data:', error);
            }
        });

        // Tampilkan teks pilihan secara realtime
        klasifikasiSelect.passedElement.element.addEventListener('change', function() {
            var selectedItems = klasifikasiSelect.getValue(); // Ambil semua item yang dipilih
            var selectedLabels = selectedItems.map(item => item.label); // Ambil teks (label)
            var displayText = selectedLabels.length > 0 ?
                "Pilihan: " + selectedLabels.join(', ') :
                "Belum ada OPD yang dipilih";
            document.getElementById('selected-opd').textContent = displayText;
        });
    });
    // document.addEventListener('DOMContentLoaded', function() {
    //     // Inisialisasi Choices.js dengan opsi multiple select
    //     var klasifikasiSelect = new Choices('#opd', {
    //         searchEnabled: true, // Aktifkan pencarian
    //         searchPlaceholderValue: "Cari opd...", // Placeholder pencarian
    //         itemSelectText: 'Pilih', // Teks saat memilih
    //         noResultsText: 'Tidak ada hasil yang ditemukan', // Pesan jika tidak ada hasil
    //         removeItemButton: true, // Tambahkan tombol hapus untuk setiap item
    //         placeholder: true, // Aktifkan placeholder
    //         placeholderValue: 'Cari opd...' // Placeholder awal
    //     });

    //     // AJAX request untuk mengambil data
    //     $.ajax({
    //         type: 'get',
    //         url: "<?php echo base_url('surat/opd') ?>",
    //         dataType: 'json', // Huruf kecil 'json', sesuai standar jQuery
    //         success: function(data) {
    //             var choices = []; // Tidak perlu opsi default karena multiple select tidak memerlukan "Pilih OPD" sebagai opsi

    //             // Mengisi opsi dari data API
    //             data['data'].forEach(function(item) {
    //                 choices.push({
    //                     value: item.id, // Nilai yang akan dikirim ke server
    //                     label: item.nama // Teks yang ditampilkan
    //                 });
    //             });

    //             // Set opsi ke Choices.js
    //             klasifikasiSelect.setChoices(choices, 'value', 'label', true);
    //         },
    //         error: function(xhr, status, error) {
    //             console.error('Error fetching OPD data:', error);
    //         }
    //     });
    // });
</script>
<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const saWarningButton = document.getElementById('sa-warning');

        if (saWarningButton) {
            saWarningButton.addEventListener('click', function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire(
                            'Deleted!',
                            'Your file has been deleted.',
                            'success'
                        )
                        // Tambahkan logika penghapusan Anda di sini
                    }
                })
            });
        } else {
            console.error('Button with ID "sa-warning" not found!');
        }
    });
</script> -->
</body>

</html>