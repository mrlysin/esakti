<?= $this->include('layout/backend/main') ?>

<head>

    <?= $title_meta ?>

    <?= $this->include('layout/backend/head-css') ?>

    <!-- Use the font-awesome icon pack for jsTree -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.11/themes/default/style.min.css" />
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
                            <h5 class="card-title">Jumlah Menu
                                <span class="text-muted fw-normal ms-2">
                                    77
                                </span>
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                            <!-- App Search-->
                            <form class="app-search d-none d-lg-block">
                                <div class="position-relative">
                                    <input type="text" class="form-control" placeholder="Cari.." name='search'
                                        value='<?= $search ?>'>
                                    <button class="btn btn-primary" type="button" id='btnsearch' value='Submit'
                                        onclick='document.getElementById("searchForm").submit();'><i
                                            class="bx bx-search-alt align-middle"></i></button>
                                </div>
                            </form>
                            <div>
                                <a href="<?= base_url('/form-menu'); ?>" class="btn btn-primary"><i
                                        class="bx bx-plus me-1"></i>Tambah Menu</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Include div for jsTree -->
                <!-- <div id="tree"></div> -->
                <div class="card">
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <?php
                            foreach ($menu as $menu) {
                                if ($menu['status'] == 0) {
                                    $s = 'class="text-warning"';
                                } else {
                                    $s = '';
                                }
                                if (!empty($menu['child'])) {
                                    echo '<li ' . $s . '>' . $menu['nama'] .
                                        ' <a href="' . base_url('form-menu-edit/' . encrypt($menu['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                        ' <a href="#" url="' . base_url('/menu/' . encrypt($menu['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a> ';
                                    echo '<ul>';

                                    foreach ($menu['child'] as $menu2) {
                                        if ($menu2['status'] == 0) {
                                            $s2 = 'class="text-warning"';
                                        } else {
                                            $s2 = '';
                                        }

                                        if (!empty($menu2['child'])) {
                                            echo '<li ' . $s2 . '>' . $menu2['nama'] .
                                                ' <a href="' . base_url('form-menu-edit/' . encrypt($menu2['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                                ' <a href="#" url="' . base_url('/menu/' . encrypt($menu2['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a> ';
                                            echo '<ul>';

                                            foreach ($menu2['child'] as $menu3) {
                                                if ($menu3['status'] == 0) {
                                                    $s3 = 'class="text-warning"';
                                                } else {
                                                    $s3 = '';
                                                }
                                                if (!empty($menu3['child'])) {
                                                    echo '<li ' . $s3 . '>' . $menu3['nama'] .
                                                        ' <a href="' . base_url('form-menu-edit/' . encrypt($menu3['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                                        ' <a href="#" url="' . base_url('/menu/' . encrypt($menu3['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a> ';
                                                    echo '<ul>';

                                                    foreach ($menu3['child'] as $menu4) {
                                                        if ($menu4['status'] == 0) {
                                                            $s4 = 'class="text-warning"';
                                                        } else {
                                                            $s4 = '';
                                                        }
                                                        if (!empty($menu4['child'])) {
                                                            echo '<li ' . $s4 . '>' . $menu4['nama'] .
                                                                ' <a href="' . base_url('form-menu-edit/' . encrypt($menu4['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                                                ' <a href="#" url="' . base_url('/menu/' . encrypt($menu4['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a> ';
                                                            echo '<ul>';
                                                        } else {
                                                            echo '<li ' . $s4 . '>' . $menu4['nama'] .
                                                                ' <a href="' . base_url('form-menu-edit/' . encrypt($menu4['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                                                ' <a href="#" url="' . base_url('/menu/' . encrypt($menu4['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a> </li>';
                                                        }
                                                    }

                                                    echo '</ul>';
                                                    echo '</li>';
                                                } else {
                                                    echo '<li ' . $s3 . '>' . $menu3['nama'] .
                                                        ' <a href="' . base_url('form-menu-edit/' . encrypt($menu3['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                                        ' <a href="#" url="' . base_url('/menu/' . encrypt($menu3['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a></li>';
                                                }
                                            }
                                            echo '</ul>';
                                            echo '</li>';
                                        } else {
                                            echo '<li ' . $s2 . '>' . $menu2['nama'] .
                                                ' <a href="' . base_url('form-menu-edit/' . encrypt($menu2['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                                ' <a href="#" url="' . base_url('/menu/' . encrypt($menu2['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a> </li>';
                                        }
                                    }
                                    echo '</ul>';
                                    echo '</li>';
                                } else {
                                    echo '<li ' . $s . '>' . $menu['nama'] .
                                        ' <a href="' . base_url('form-menu-edit/' . encrypt($menu['id'])) . '" title="Edit" class="text-primary"> <i class="fa fa-edit"></i></a> ' .
                                        ' <a href="#" url="' . base_url('/menu/' . encrypt($menu['id'])) . '" title="Hapus" class="hapus text-danger"> <i class="fa fa-times"></i></a> </li>';
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>


            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <?= $this->include('layout/backend/footer') ?>

    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->

<?= $this->include('layout/backend/right-sidebar') ?>

<?= $this->include('layout/backend/vendor-scripts') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.11/jstree.min.js"></script>

<script>

    $(".hapus").on("click", function (ev) {
        ev.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('url');
        Swal.fire({
            title: "Hapus",
            text: "Anda yakin ingin menghapus data ini?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#2ab57d",
            cancelButtonColor: "#fd625e",
            confirmButtonText: "Ya, hapus",
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    type: "DELETE",
                    url: urlToRedirect,
                    success: function (data) {
                        if (data['status'] == 200) {
                            Swal.fire('Hapus!', "Data berhasil di hapus", 'success').then(function () {
                                window.location = data['id'];
                            });
                        } else {
                            Swal.fire('Hapus!', 'Data gagal di hapus', 'error');
                        }

                    }
                });
            }
        });
    });
</script>



</body>

</html>