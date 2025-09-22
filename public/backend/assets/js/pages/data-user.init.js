$(document).ready(function () {
  $("#datatable").DataTable();

  //Buttons examples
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
    if (event.target.classList.contains("sa-warning")) {
      const url = event.target.getAttribute("url");
      const userName = event.target.getAttribute("data-username");
      Swal.fire({
        title: "Reset password?",
        html: `Reset password ke 12345678 untuk user ini? <br/><b>${userName}</b>`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#2ab57d",
        cancelButtonColor: "#fd625e",
        confirmButtonText: "Ya, reset",
      }).then(function (result) {
        if (result.value) {
          $.ajax({
            type: "GET",
            url: url,
            success: function (data) {
              if (data['status'] == 200) {
                Swal.fire('Reset!', "Password berhasil di reset", 'success').then(function () {
                  window.location = data['url'];
                });
              } else {
                Swal.fire('Reset!', 'Password gagal di reset' + data['status'], 'error');
              }
            }
          });
        }
      });
    }
  });
});
