<!-- //SECTION - Mains -->
<?= $this->include('layout/backend/main') ?>

<!-- //SECTION - Head -->

<head>
    <?= $title_meta ?>
    <?= $this->include('layout/backend/head-css') ?>
</head>

<!-- //SECTION - Body -->
<?= $this->include('layout/backend/body') ?>

<!-- //SECTION - Layout -->
<div id="layout-wrapper">

    <!-- //SECTION - Menu -->
    <?= $this->include('layout/backend/menu') ?>

    <!-- //SECTION - Main Content start -->
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <?= $page_title ?>
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="card-title">Jumlah Konten
                                <span class="text-muted fw-normal ms-2">
                                    <?php echo "($total)" ?>
                                </span>
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                            <!-- App Search-->
                            <form class="app-search d-none d-lg-block">
                                <div class="position-relative">
                                    <input type="text" class="form-control" placeholder="Cari.." name='search' value='<?= $search ?>'>
                                    <button class="btn btn-primary" type="button" id='btnsearch' value='Submit' onclick='document.getElementById("searchForm").submit();'><i class="bx bx-search-alt align-middle"></i></button>
                                </div>
                            </form>
                            <div>
                                <a href="<?= base_url('/form-berita'); ?>" class="btn btn-primary"><i class="bx bx-plus me-1"></i>Tambah Konten</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php
                    foreach ($isi as $kon) { ?>
                        <div class="col-xl-4 col-sm-6">
                            <div class="card">
                                <div class="">
                                    <img width="100%" src="<?php echo base_url('public/uploads/post_images/' . $kon['gambar']); ?>" alt="" class="img-fluid">
                                </div>
                                <div class="card-body">
                                    <!-- //REVIEW - Menu berita belum muncul -->
                                    <p class="text-muted mb-2">
                                        <?php echo $kon['menu'] ?>
                                    </p>
                                    <p class="text-muted mb-2">
                                        <?php echo Tgl_Indo($kon['tanggal_post']) ?>
                                    </p>
                                    <h5 class="">
                                        <a href="<?php echo base_url('/detail-admin-berita/' . encrypt($kon['id'])) ?>" class="text-body">
                                            <?php echo short_string($kon['judul'], 4) ?>
                                        </a>
                                    </h5>
                                    <p class="mb-0 font-size-15">
                                        <?php echo short_string($kon['isi'], 11) ?>
                                    </p>
                                    <div class="mt-3">
                                        <a href="<?= base_url('/detail-admin-berita/' . encrypt($kon['id'])); ?>" class="align-middle font-size-15">Baca selengkapnya <i class="mdi mdi-chevron-right"></i></a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    <?php } ?>
                    <?= $pager->links('konten', 'cutom_pager'); ?>
                </div>
            </div>
        </div>
        <!-- //SECTION - Footer -->
        <?= $this->include('layout/backend/footer') ?>
    </div>
</div>
<!-- //SECTION - Main Content end -->

<!-- //SECTION - Sidebar -->
<?= $this->include('layout/backend/right-sidebar') ?>
<!-- //SECTION - Script -->
<?= $this->include('layout/backend/vendor-scripts') ?>


</body>

</html>