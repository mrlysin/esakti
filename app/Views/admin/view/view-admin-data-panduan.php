<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>
    <!-- DataTables -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/choices.js/public/assets/styles/choices.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url('public/backend/assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css'); ?>" rel="stylesheet" type="text/css" />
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
                            <div class="card-header">
                                <button type="button" data-bs-toggle="modal" data-bs-target="#addpanduan" class="sa-primary btn btn-primary waves-effect btn-label waves-light">
                                    <i class="bx bx-plus label-icon"></i> Tambah Panduan
                                </button>
                            </div>
                            <div class="card-body p-4">
                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1;
                                        foreach ($data_user as $user) { ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $user['nama']; ?></td>
                                                <td>
                                                    <button type="button" data-url='<?php echo  $user['file']; ?>' data-bs-toggle="modal" data-bs-target="#lihat" class="lihat sa-success btn btn-success waves-effect btn-label waves-light" style="padding-top: 2px; padding-bottom: 2px;">
                                                        <i class="bx bx-book-content label-icon"></i> Lihat
                                                    </button>
                                                    <button type="button" id="<?= encrypt($user['id']) ?>" url="<?= base_url('surat/delete_panduan'); ?>" data-username="<?= $user['nama']; ?>" class="delete btn btn-danger waves-effect btn-label waves-light" style="padding-top: 2px; padding-bottom: 2px;">
                                                        <i class="bx bx-trash label-icon"></i> Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?= $this->include('layout/backend/footer') ?>
    </div>
</div>

<div class="modal fade" id="addpanduan" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="panduan" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Tambah Panduan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="notif"></div>
                    <div class="img-container">
                        <label>Nama Panduan</label>
                        <input type="lext" class="form-control" id="nama" name="nama">
                        <label>Embed Video</label>
                        <input type="lext" class="form-control" id="video" name="video">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="simpan btn btn-primary" id="save"><i class="bx bx-save me-1"></i> Simpan</button>
                    <button type="button" disabled class="loading btn btn-primary" style="display: none;">
                        <i class="bx bx-loader bx-spin font-size-16 align-middle me-1"></i> Menyimpan...
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="lihat" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Lihat Panduan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="ratio ratio-16x9">
                    <iframe id="videoFrame" src="" title="YouTube video" allowfullscreen></iframe>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all "Lihat" buttons
        const lihatButtons = document.querySelectorAll('.lihat');
        const modal = document.getElementById('lihat');
        const videoFrame = document.getElementById('videoFrame');

        // Add click event to each button
        lihatButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                // Get the URL from the data-url attribute
                const youtubeUrl = this.getAttribute('data-url');

                if (youtubeUrl && youtubeUrl.includes('youtu')) {
                    // Convert different YouTube URL formats to embed format
                    let embedUrl = youtubeUrl;

                    // Handle youtube.com/watch?v=ID format
                    if (youtubeUrl.includes('youtube.com/watch')) {
                        try {
                            const url = new URL(youtubeUrl);
                            const videoId = url.searchParams.get('v');
                            if (videoId) {
                                embedUrl = `https://www.youtube.com/embed/${videoId}`;

                                // Preserve any timestamp if present
                                if (url.searchParams.get('t')) {
                                    embedUrl += `?start=${url.searchParams.get('t')}`;
                                } else if (url.searchParams.get('start')) {
                                    embedUrl += `?start=${url.searchParams.get('start')}`;
                                }
                            }
                        } catch (e) {
                            console.error('Error parsing YouTube URL:', e);
                        }
                    }
                    // Handle youtu.be/ID format
                    else if (youtubeUrl.includes('youtu.be/')) {
                        try {
                            // Extract video ID from short URL
                            let videoId = youtubeUrl.split('youtu.be/')[1];

                            // Remove any query parameters from the ID
                            if (videoId.includes('?')) {
                                const queryIndex = videoId.indexOf('?');
                                const queryParams = videoId.substring(queryIndex + 1);
                                videoId = videoId.substring(0, queryIndex);

                                embedUrl = `https://www.youtube.com/embed/${videoId}`;

                                // Parse query params to find timestamp if present
                                const params = new URLSearchParams(queryParams);
                                if (params.get('t')) {
                                    embedUrl += `?start=${params.get('t')}`;
                                } else if (params.get('start')) {
                                    embedUrl += `?start=${params.get('start')}`;
                                }
                            } else {
                                embedUrl = `https://www.youtube.com/embed/${videoId}`;
                            }
                        } catch (e) {
                            console.error('Error parsing YouTube short URL:', e);
                        }
                    }

                    // Set the iframe src to the embed URL
                    videoFrame.src = embedUrl;
                }
            });
        });

        // Reset iframe when modal is closed
        if (modal) {
            modal.addEventListener('hidden.bs.modal', function() {
                if (videoFrame) {
                    videoFrame.src = '';
                }
            });
        }
    });
</script>

<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>
<!-- pristine js -->
<script src="<?php echo base_url('public/backend/assets/libs/pristinejs/pristine.min.js') ?>"></script>
<!-- form validation -->
<!-- Required datatable js -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<!-- Buttons examples -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/jszip/jszip.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.html5.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.print.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js'); ?>"></script>

<!-- Responsive examples -->
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js'); ?>"></script>

<script src="<?php echo base_url('public/backend/assets/libs/sweetalert2/sweetalert2.min.js'); ?>"></script>

<!-- Datatable init js -->
<script src="<?php echo base_url('public/backend/assets/js/pages/data-panduan.js'); ?>"></script>

</body>

</html>