$(document).ready(function () {
    ////////// START //////////////////////////////////////////////////////////////////////
    //check admin password is correct or not
    $("#current_password").keyup(function () {
        var current_password = $("#current_password").val();
        //alert(current_password);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: 'post',
            url: '/dashboard/check-admin-password',
            data: {current_password: current_password},
            success: function (resp) {
                //alert(resp);
                if (resp == "false") {
                    $("#check_password").html("<font color='red'>كلمة المرور الحالية غير صحيحة</font>");
                } else if (resp == "true") {
                    $("#check_password").html("<font color='green'>كلمة المرور الحالية صحيحة</font>");
                }
               
            }, error: function () {
                alert('Error');
            }
        });
    })
    //check user password is correct or not
    $("#current_password_user").keyup(function () {
        var current_password = $("#current_password_user").val();
        //alert(current_password);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: 'post',
            url: '/check-user-password',
            data: {current_password: current_password},
            success: function (resp) {
                //alert(resp);
                if (resp == "false") {
                    $("#check_user_password").html("<font color='red'>كلمة المرور خاطئة</font>");
                } else if (resp == "true") {
                    $("#check_user_password").html("<font color='green'>كلمة المرور صحيحة</font>");
                }
               
            }, error: function () {
                alert('Error');
            }
        });
    })
    //end check admin password is correct or not
    //confirm soft Delete
    $(document).on("click", ".confirmDeleteTrashe", function () {
        var sec = $(this).attr("sec");
        var module = $(this).attr("module");
        var moduleid = $(this).attr("moduleid");
        // alert(module); die();
        Swal.fire({
            title: "هل أنت واثق؟",
            text: "سوف يتم حذف البيانات",
            icon: "تحذير",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            cancelButtonText: "الغاء",
            confirmButtonText: "نعم ، احذف!",
        }).then((result) => {
            if (result.isConfirmed) {
                // Swal.fire("تم الحذف!", "تم حذف البيانات.", "النجاح");
                window.location =
                    "/dashboard/" + sec + "/" + module + "/" + moduleid;
                // window.location = "/admin/" + sec +"/delete/" + moduleid;
            }
        });
    });
    //confirm Delete
    $(document).on("click", ".confirmDelete", function () {
        var sec = $(this).attr("sec");
        var module = $(this).attr("module");
        var moduleid = $(this).attr("moduleid");
        // alert(module); die();
        Swal.fire({
            title: "هل أنت واثق؟",
            text: "سوف يتم الحذف بشكل نهائى , لن تتمكن من التراجع عن هذا!",
            icon: "تحذير",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            cancelButtonText: "الغاء",
            confirmButtonText: "نعم ، احذف!",
        }).then((result) => {
            if (result.isConfirmed) {
                // Swal.fire("تم الحذف!", "تم حذف البيانات بشكل نهائى.", "النجاح");
                window.location =
                    "/dashboard/" + sec + "/" + module + "/" + moduleid;
                // window.location = "/admin/" + sec +"/delete/" + moduleid;
            }
        });
    });
    // Section status
    $('input[name="toogleSection"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/sections/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Service status
    $('input[name="toogleService"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/services/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Banner status
    $('input[name="toogleBanner"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/banners/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Partner status
    $('input[name="tooglePartner"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/partners/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Team status
    $('input[name="toogleTeam"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/teams/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Testimonial status
    $('input[name="toogleTestimonial"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/testimonials/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Project status
    $('input[name="toogleProject"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/projects/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Client status
    $('input[name="toogleClient"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/clients/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Video status
    $('input[name="toogleVideo"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/videos/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Skill status
    $('input[name="toogleSkill"]').change(function (){
        var mode=$(this).prop('checked');
        var id=$(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
            },
            type: 'POST',
            url: '/dashboard/skills/status',
            data:{
                mode:mode,
                id:id,
            },
            success:function(response){
                if(response.status){
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    if (response['active'] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response['active'] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                }else{
                    // alert('Please try agin.');
                    toastr.error('Please try agin.','Error');
                }
            }
        })
    });
    // Blog status
    $('input[name="toogleBlog"]').change(function (){
        var mode=$(this).prop('checked');
        var id=$(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
            },
            type: 'POST',
            url: '/dashboard/blogs/status',
            data:{
                mode:mode,
                id:id,
            },
            success:function(response){
                if(response.status){
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    if (response['active'] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response['active'] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                }else{
                    // alert('Please try agin.');
                    toastr.error('Please try agin.','Error');
                }
            }
        })
    });
    // Admin status
    $('input[name="toogleAdmin"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/admins/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // Setting status
    $('input[name="toogleSetting"]').change(function () {
        var mode = $(this).prop("checked");
        var id = $(this).val();
        // alert(mode);
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf_token"]').attr("content"),
            },
            type: "POST",
            url: "/dashboard/setting/status",
            data: {
                mode: mode,
                id: id,
            },
            success: function (response) {
                if (response.status) {
                    // alert(response.msg);
                    // toastr.success(response.msg,'الحالة');
                    toastr.success(response.msg, response.active, {
                        showMethod: "slideDown",
                        hideMethod: "slideUp",
                        timeOut: 2000,
                    });
                    if (response["active"] == 0) {
                        // $("#section-" + section_id).html("<i class='ft-square' status='Inactive'></i>");
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                    } else if (response["active"] == 1) {
                        // toastr.success(response.msg, 'الحالة', {"showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000});
                        // $("#section-" + section_id).html("<i class='ft-check-square' status='Active'></i>");
                    }
                } else {
                    // alert('Please try agin.');
                    toastr.error("Please try agin.", "Error");
                }
            },
        });
    });
    // show/hide coupon field for manual/automatic
    $("#ManualCoupon").click(function () {
        $("#couponField").show();

    });
    $("#AutomaticCoupon").click(function () {
        $("#couponField").hide();

    });
    ////////// END //////////////////////////////////////////////////////////////////////
});
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    