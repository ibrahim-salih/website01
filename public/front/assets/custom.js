$(document).ready(function () {
    ///////////Start/////////////////

    // validate contactForm Home
    $("#contactFormH").submit(function () {
        // $(".loader").show();
        var formdata = $(this).serialize();
        // alert(formdata);
        $.ajax({
            url: "/contact/send",
            type: "POST",
            data: formdata,
            success: function (resp) {
                if (resp.type == "error") {
                    // alert(resp.message)
                    $.each(resp.errors, function (i, error) {
                        // $("#contact-"+i).attr('style','color:white');
                        $("#contact-" + i).html("" + error + "");

                        setTimeout(function () {
                            $("#contact-" + i).css({ display: "none" });
                        }, 3000);
                    });
                } else if (resp.type == "success") {
                    // alert(resp.message)
                    // $(".loader").hide();
                    // $("#subscribe-success").attr('style','color:green');
                    $("#contact-success").html("" + resp.message + "");

                    setTimeout(function () {
                        $("#contact-success").css({ display: "none" });
                    }, 3000);
                    // Swal.fire({
                    //     position: 'top-end',
                    //     icon: 'success',
                    //     title: ''+resp.message+'',
                    //     showConfirmButton: false,
                    //     timer: 1500
                    //   })
                    // window.location.href = resp.url;
                }
            },
            error: function () {
                alert("Error");
            },
        });
    });
    // Check User Email Exists
    $("#email").keyup(function () {
        var email = $(this).val();
        $.ajax({
            type: "get",
            url: "/check-email",
            data: { email: email },
            success: function (resp) {
                if (resp == "false") {
                    $("#forget-email").html(
                        "<font color='red'>Invalid email</font>"
                    );
                } else if (resp == "true") {
                    $("#forget-email").html(
                        "<font color='green'>Email is valid</font>"
                    );
                }
            },
            error: function () {
                alert("Error");
            },
        });
    });
    // validate Forget Password User
    $("#forgetPasswordUser").submit(function () {
        // $(".loader").show();
        var formdata = $(this).serialize();
        // alert(formdata);
        $.ajax({
            url: "/forget-password-post",
            type: "POST",
            data: formdata,
            success: function (resp) {
                if (resp.type == "error") {
                    // $(".loader").hide();
                    $.each(resp.errors, function (i, error) {
                        $("#forget-" + i).attr("style", "color:red");
                        $("#forget-" + i).html("" + error + "");

                        setTimeout(function () {
                            $("#forget-" + i).css({ display: "none" });
                        }, 3000);
                    });
                } else if (resp.type == "success") {
                    // alert(resp.message)
                    // $(".loader").hide();
                    $("#forget-success").attr("style", "color:green");
                    $("#forget-success").html("" + resp.message + "");
                    // setTimeout(function () {
                    //     $("#register-success").css({'display':'none'});
                    // },3000);

                    // window.location.href = resp.url;
                }
            },
            error: function () {
                alert("Error");
            },
        });
    });
    //////////ENDS///////////////////
});
