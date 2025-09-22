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

                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <h5 class="card-title">Jumlah Foto <span class="text-muted fw-normal ms-2">
                                    <?php echo "($total)" ?>
                                </span></h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                            <form class="app-search d-none d-lg-block">
                                <div class="position-relative">
                                    <input type="text" class="form-control" placeholder="Search..." name='search' value='<?= $search ?>'>
                                    <button class="btn btn-primary" type="button" id='btnsearch' value='Submit' onclick='document.getElementById("searchForm").submit();'><i class="bx bx-search-alt align-middle"></i></button>
                                </div>
                            </form>
                            <div>
                                <a href="<?= base_url('/form-galeri'); ?>" class="btn btn-primary"><i class="bx bx-plus me-1"></i> Tambah Foto</a>
                            </div>


                        </div>

                    </div>
                </div>
                <!-- end row -->

                <div class="row">

                    <?php
                    foreach ($isi as $kon) { ?>
                        <div class="col-xl-4 col-sm-6">
                            <div class="card">
                                <div class="">
                                    <img width="100%" src="<?php echo base_url('public/uploads/images/' . $kon['gambar']); ?>" alt="" class="img-fluid">
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-2"><?php echo  Tgl_Indo($kon['tanggal']); ?></p>
                                    <h5 class="">
                                        <a href="<?= base_url('/detail-admin-galeri/' . encrypt($kon['id'])); ?>" class="text-body">
                                            <?php echo short_string($kon['nama'], 4) ?>
                                        </a>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?= $pager->links('konten', 'cutom_pager'); ?>
                </div>
            </div>
        </div>


        <?= $this->include('layout/backend/footer') ?>
    </div>
</div>
<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

</body>

</html>