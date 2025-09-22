const apiUrl = window.location.origin;
const uid = $('#uid').val();
$("form#user").submit(function (e) {
    e.preventDefault();
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: apiUrl + "/user/update/" + uid,
        type: 'POST',
        dataType: 'Json',
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            $(".loading").show();
            $(".save").hide();
        },
        success: function (data) {
            if (data['status'] == 200) {
                $('#info').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                setTimeout(function () {
                    window.location.href = data['id'];
                }, 1500);
            } else {
                $(".loading").hide();
                $(".save").show();
                $('#info').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
            }
        }
    });
});

$("form#formreset").submit(function (e) {
    e.preventDefault();
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: apiUrl + "/user/resetpass/" + uid,
        type: 'POST',
        dataType: 'Json',
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            $(".loading-res").show();
            $(".save-res").hide();
        },
        success: function (data) {
            if (data['status'] == 200) {
                $('#resetpassword').modal('hide');
                $('#info').html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
                setTimeout(function () {
                    window.location.href = data['id'];
                }, 1500);
            } else {
                $(".loading-res").hide();
                $(".save-res").show();
                $('#infopas').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data['notif'] + '</div>');
            }
        }
    });
});

window.addEventListener('DOMContentLoaded', function () {
    var avatar = document.getElementById('profile-img');
    var image = document.getElementById('uploadedAvatar');
    var input = document.getElementById('file-input');
    var cropBtn = document.getElementById('crop');
    var save = document.getElementById('crop_button');

    var $modal = $('#cropAvatarmodal');
    var cropper;

    $('[data-toggle="tooltip"]').tooltip();

    input.addEventListener('change', function (e) {
        if (cropper) {
            cropper.destroy();
        }
        var files = e.target.files;
        var done = function (url) {
            console.log(input.value)
            image.src = url;
            $modal.modal('show');
        };

        if (files && files.length > 0) {
            let file = files[0];
            reader = new FileReader();
            reader.onload = function (e) {
                done(reader.result);
            };
            reader.readAsDataURL(file);
        }
    });

    $modal.on('shown.bs.modal', function () {
        cropper = new Cropper(image, {
            aspectRatio: 1 / 1,
            viewMode: 2,
        });
    }).on('hidden.bs.modal', function () {
        // cropper.destroy();
        // cropper = null;
    });

    cropBtn.addEventListener('click', function () {
        $modal.modal('hide');
        cropper.getCroppedCanvas().toBlob(function (blob) {
            var formData = new FormData();
            formData.append('gambar', blob);
            $.ajax(apiUrl + "/user/addimage/" + uid, {
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (result) {
                    console.log(result);
                    if (result['status'] == 200) {
                        $("#info").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        setTimeout(function () {
                            window.location.href = result['id'];
                        }, 1500);
                    } else {
                        $("#info").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + result['notif'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>')
                    }
                },
                error: function (result) {
                    console.log(result);
                }
            });
        })
    })
});

$(".password-addon").on('click', function () {
    if ($(this).siblings('input').length > 0) {
        $(this).siblings('input').attr('type') == "password" ? $(this).siblings('input').attr('type', 'input') : $(this).siblings('input').attr('type', 'password');
    }
});