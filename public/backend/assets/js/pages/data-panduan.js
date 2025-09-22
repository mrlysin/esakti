const apiUrl = window.location.origin;
$(document).ready(function () {
    $("#datatable").DataTable();
    var table = $("#datatable-buttons").DataTable({
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"],
        ],
    });
    table
        .buttons()
        .container()
        .appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)");

    $(".dataTables_length select").addClass("form-select form-select-sm");
});

document.addEventListener("DOMContentLoaded", function () {
    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("delete")) {
            const url = event.target.getAttribute("url");
            const id = event.target.getAttribute("id");
            const userName = event.target.getAttribute("data-username");
            Swal.fire({
                title: "Hapus",
                html: `Anda yakin ingin menghapus data ini? <br/><b>${userName}</b>`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#2ab57d",
                cancelButtonColor: "#fd625e",
                confirmButtonText: "Ya, hapus",
            }).then(function (result) {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        data: { 'id': id },
                        url: url,
                        success: function (data) {
                            if (data['status'] == 200) {
                                Swal.fire('Hapus!', "Data berhasil di hapus", 'success').then(function () {
                                    window.location = data['url'];
                                });
                            } else {
                                Swal.fire('Hapus!', 'Data gagal di hapus' + data['status'], 'error');
                            }
                        }
                    });
                }
            });
        }
    });
});

$('.lihat').click(function () {
    url = $(this).attr("url");
    $('#isi').attr('src', url);
})

$("form#panduan").submit(function (e) {
    e.preventDefault();
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: apiUrl + "/surat/addPanduan",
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
                    window.location = result['url'];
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
