import validation from "./validation";
import UsershowHidePassword from "./UsershowHidePassword.js";

$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    let validate = new validation();
    let show_hide = new UsershowHidePassword();

    show_hide.password(); // show or hide password
    show_hide.confirm_password();

    $(document).on("submit", "#register", function (e) {
        e.preventDefault();
        let name = $(this).find("#name").val();
        let email = $(this).find("#email").val();
        let password = $(this).find("#password").val();

        let email_error = document.getElementById("email_error");

        let password_confirmation = $(this)
            .find("#password_confirmation")
            .val();
        console.log(password);
        console.log(password_confirmation);

        $.ajax({
            url: "/api/register/store",
            method: "POST",
            headers: {
                Accept: "application/json",
            },
            data: {
                name: name,
                email: email,
                password: password,
                password_confirmation: password_confirmation,
            },
            success: function (response) {
                Swal.fire({
                    title: "Success",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "OK",
                });
                $("#register")[0].reset();
            },

            error: function (xhr) {
                validate.validateEmail(email, xhr);
                validate.validateName(name);
                validate.validatePassword(password, password_confirmation);
                validate.error_reset();
            },
        });
    });

    $(document).on("submit", "#login", function (e) {
        e.preventDefault();
        let email = $(this).find("#email").val();
        let password = $(this).find("#password").val();
        let remember_token = $(this).find("#remember_token").val();
        console.log(email);
        console.log(password);
        $.ajax({
            url: "/api/csrf-cookie",
            method: "GET",
            xhrFields: {
                withCredentials: true,
            },
        }).then(() => {
            $.ajax({
                url: "/api/login/store",
                method: "POST",
                xhrFields: {
                    withCredentials: true,
                },
                headers: {
                    Accept: "application/json",
                },
                data: {
                    email: email,
                    password: password,
                    remember_token: remember_token,
                },
                success: function (response) {
                    $("#login")[0].reset();
                    setTimeout(function () {
                        window.location.replace("/Homepage");
                    }, 2000);

                    Swal.fire({
                        title: "Error",
                        text: response.message,
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                },
                error: function () {
                    validate.login_validation(email, password);
                    validate.error_reset();
                },
            });
        });
    });

    $(document).on("submit", "#forgetPassword", function (e) {
        e.preventDefault();

        let email = $(this).find("#email").val();

        $.ajax({
            url: "/api/forget_Password_submit",
            method: "POST",
            data: { email: email },
            headers: {
                Accept: "application/json",
            },
            success: function (response) {
                Swal.fire({
                    title: "Success",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "OK",
                });
                $("#forgetPassword")[0].reset();
                console.log(response.link);
            },
            error: function () {
                validate.validateEmail(email);
                validate.error_reset();
            },
        });
    });

    $(document).on("submit", "#resetPassword", function (e) {
        e.preventDefault();

        let password = $(this).find("#password").val();
        let confirm_password = $(this).find("#confirm_password").val();
        let token = $(this).find("#token").val();
        let email = $(this).find("#email").val();

        $.ajax({
            url: "/api/reset_password/" + token + "/" + email,
            method: "POST",
            data: { password: password, confirm_password: confirm_password },
            headers: {
                Accept: "application/json",
            },
            success: function (response) {
                Swal.fire({
                    title: "Success",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "OK",
                });
                $("#resetPassword")[0].reset();
                console.log(response.new_password);
            },
            error: function () {
                validate.validatePassword(password, confirm_password);
                validate.error_reset();
            },
        });
    });

    $(document).on("submit", "#logout", function (e) {
        e.preventDefault();
        $.ajax({
            url: "/api/logout",
            method: "POST",
            headers: {
                Accept: "application/json",
            },
            success: function (response) {
                setTimeout(function () {
                    window.location.replace("/api/login/create");
                }, 2000);
                Swal.fire({
                    title: "Success",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "OK",
                });
            },
        });
    });

    $(document).on("submit", "#user_information", function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        let user_id = $(this).find("#user_id").val();
        let firstname = formData.get("firstname");
        let lastname = formData.get("lastname");
        let age = formData.get("age");
        let gender = formData.get("gender");
        let phone_number = formData.get("phone_number");
        let body_type = formData.get("body_type");
        let height = formData.get("height");
        let weight = formData.get("weight");
        let body_fat = formData.get("body_fat");
        let experience_type = formData.get("experience_type");
        let activity_type = formData.get("activity_type");

        let profile_photo = formData.get("profile_photo");
        let physique_photo = formData.get("physique_photo");

        let profile_pic = document.getElementById("profile");
        let physique_pic = document.getElementById("physique");

        $.ajax({
            url: "/user/store/information",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                //wal(response.message);
                Swal.fire({
                    title: "Success",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "OK",
                });

                setTimeout(function () {
                    window.location.replace("/goal");
                }, 2000);
            },
            error: function () {
                validate.validate_info(
                    firstname,
                    lastname,
                    profile_photo,
                    physique_photo,
                    age,
                    gender,
                    phone_number,
                    body_type,
                    height,
                    weight,
                    body_fat,
                    experience_type,
                    activity_type,
                );
                validate.information_error_reset();
            },
        });
    });

    $(document).on("submit", "#update_user_information", function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        let user_id = formData.get("user_id");
        let firstname = formData.get("firstname");
        let lastname = formData.get("lastname");
        let age = formData.get("age");
        let gender = formData.get("gender");
        let phone_number = formData.get("phone_number");
        let body_type = formData.get("body_type");
        let height = formData.get("height");
        let weight = formData.get("weight");
        let body_fat = formData.get("body_fat");
        let experience_type = formData.get("experience_type");
        let activity_type = formData.get("activity_type");

        let profile_photo = formData.get("profile_photo");
        let physique_photo = formData.get("physique_photo");

        Swal.fire({
            title: "Do you want to update your information?",
            showDenyButton: true,
            confirmButtonText: "Update",
            denyButtonText: `Don't Update`,
        }).then((result) => {
            if (result.isConfirmed)
                $.ajax({
                    url: "/api/update/user-information",
                    method: "POST",
                    headers: {
                        Accept: "application/json",
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        Swal.fire({
                            title: "Success",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "continue",
                        });

                        setTimeout(function () {
                            window.location.replace(
                                "/user/view-information/" + user_id,
                            );
                        }, 3000);
                    },
                    error: function () {},
                });
            else if (result.isDenied)
                Swal.fire("Changes are not saved", "", "info");
        });
    });

    //update_images();

    function update_images() {
        let profile_photo = document.getElementById("profile_photo"); //input
        let physique_photo = document.getElementById("physique_photo"); //input

        let profile_pic = document.getElementById("profile"); //image
        let physique_pic = document.getElementById("physique"); //image

        if (!profile_photo) return;
        if (!profile_pic) return;
        if (!physique_photo) return;
        if (!physique_pic) return;

        profile_photo.onchange = function () {
            profile_pic.src = URL.createObjectURL(profile_photo.files[0]);
        };

        physique_photo.onchange = function () {
            physique_pic.src = URL.createObjectURL(physique_photo.files[0]);
        };
    }

    $(document).on("submit", "#fitness_goal", function (e) {
        e.preventDefault();

        let userInfo_id = $(this).find("#userInfo_id ").val();
        let goal = $(this).find("#goal").val();
        let reason = $(this).find("#reason").val();

        $.ajax({
            url: "/store-goal",
            method: "POST",
            data: { userInfo_id: userInfo_id, goal: goal, reason: reason },
            success: function (response) {
                // swal(response.message);
                Swal.fire({
                    title: "Success",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "OK",
                });
                setTimeout(function () {
                    window.location.replace("/Homepage");
                }, 3000);

                $("#fitness_goal")[0].reset();
            },
            error: function () {
                validate.fitnessGoal_error(goal, reason);
                validate.fitnessGaol_error_reset();
            },
        });
    });

    $(document).on("submit", "#update_fitness_goal", function (e) {
        e.preventDefault();

        let userInfo_id = $(this).find("#userInfo_id").val();
        let user_id = $(this).find("#user_id").val();
        let goal = $(this).find("#goal").val();
        let reason = $(this).find("#reason").val();

        Swal.fire({
            title: "Do you want to update your goal?",
            showDenyButton: true,
            confirmButtonText: "Update",
            denyButtonText: `Don't Update`,
        }).then((result) => {
            if (result.isConfirmed)
                $.ajax({
                    url: "/user/update/user_goal",
                    method: "PUT",
                    data: {
                        userInfo_id: userInfo_id,
                        goal: goal,
                        reason: reason,
                    },
                    success: function () {
                        Swal.fire({
                            title: "Success",
                            text: "Fitness goal updated",
                            icon: "success",
                            confirmButtonText: "OK",
                        });
                        setTimeout(function () {
                            window.location.replace(
                                "/user/view-information/" + user_id,
                            );
                        }, 3000);

                        $("#update_fitness_goal")[0].reset();
                    },
                    error: function () {
                        //  validate.fitnessGoal_error(goal, reason);
                        //validate.fitnessGaol_error_reset();
                    },
                });
            else if (result.isDenied)
                Swal.fire("Changes are not saved", "", "info");
        });
    });

    function interpetBmi(bmi) {
        //  let status = '';
        let bmi_status = document.getElementById("bmi_status");
        if (bmi < 18.5) {
            bmi_status.textContent = "Underweight";
        } else if (bmi >= 19 && bmi <= 25) {
            bmi_status.textContent = "Healthy weight";
        } else if (bmi >= 26 && bmi <= 30) {
            bmi_status.textContent = "Overweight";
        }
        if (bmi > 30) {
            bmi_status.textContent = "Obesity";
        }

        return bmi_status;
    }

    //calculate_bmi
    $(document).on("submit", "#calculate_bmi", function (e) {
        e.preventDefault();
        let height = $(this).find("#height").val();
        let weight = $(this).find("#weight").val();

        let height_error = document.getElementById("height_error");
        let weight_error = document.getElementById("weight_error");

        let bmi_result = document.getElementById("bmi_result");

        if (isNaN(height) || height <= 0) {
            height_error.textContent = "Please enter valid height KG value";
        }

        if (isNaN(weight) || weight <= 0) {
            weight_error.textContent = "Please enter valid weight KG value";
        }
        const heightMeters = height / 100;
        const bmi = weight / Math.pow(heightMeters, 2);

        interpetBmi(bmi);
        bmi_result.textContent = bmi.toFixed(2);
    });
});
