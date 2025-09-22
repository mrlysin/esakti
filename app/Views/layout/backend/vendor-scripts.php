<!-- JAVASCRIPT -->
<script src="<?php echo base_url('public/backend/assets/libs/jquery/jquery.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/metismenu/metisMenu.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/simplebar/simplebar.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/node-waves/waves.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/feather-icons/feather.min.js') ?>"></script>
<!-- pace js -->
<script src="<?php echo base_url('public/backend/assets/libs/pace-js/pace.min.js') ?>"></script>


<!-- apexcharts -->
<script src="<?php echo base_url('public/backend/assets/libs/apexcharts/apexcharts.min.js') ?>"></script>

<!-- Plugins js-->
<script src="<?php echo base_url('public/backend/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.min.js') ?>"></script>
<script src="<?php echo base_url('public/backend/assets/libs/admin-resources/jquery.vectormap/maps/jquery-jvectormap-world-mill-en.js') ?>"></script>
<!-- dashboard init -->
<script src="<?php echo base_url('public/backend/assets/js/app.js') ?>"></script>

<!-- <script>
    document.getElementById("hapus").addEventListener("click", function(ev) {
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
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type: "DELETE",
                    url: urlToRedirect,
                    success: function(data) {
                        if (data['status'] == 200) {
                            Swal.fire('Hapus!', "Data berhasil di hapus", 'success').then(function() {
                                window.location = data['url'];
                            });
                        } else {
                            Swal.fire('Hapus!', 'Data gagal di hapus', 'error');
                        }

                    }
                });
            }
        });
    });

    $(".hapusfile").on("click", function(ev) {
        ev.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('url');
        Swal.fire({
            title: "Hapus",
            text: "Anda yakin ingin menghapus file ini?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#2ab57d",
            cancelButtonColor: "#fd625e",
            confirmButtonText: "Ya, hapus",
        }).then(function(result) {
            if (result.value) {
                $.ajax({
                    type: "DELETE",
                    url: urlToRedirect,
                    success: function(data) {
                        if (data['status'] == 200) {
                            Swal.fire('Hapus!', "Data berhasil di hapus", 'success').then(function() {
                                window.location = data['url'];
                            });
                        } else {
                            Swal.fire('Hapus!', 'Data gagal di hapus', 'error');
                        }

                    }
                });
            }
        });
    });
</script> -->