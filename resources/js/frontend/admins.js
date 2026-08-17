import validation from "./validation.js";
import admin_validation from "./admin_validation.js";
import fetch_data from "./fetch_data.js";
import AdminshowHidePassword from "./AdminshowHidePassword.js";

class admins {
    
    constructor() {
        this.validate = new validation();
        this.adminValidation = new admin_validation();
        this.fetchData = new fetch_data(this);
    }

    register() {

        let admin_register = document.getElementById("admin_register");

        if (!admin_register) {
            return;
        }

        admin_register.addEventListener("submit", async (event) => {
            event.preventDefault();

            let formData = new FormData(admin_register);
            let admin_email = formData.get("email");
            let admin_name = formData.get("admin_name");
            let password = formData.get("password");
            let password_confirmation = formData.get("password_confirmation");

            let id = formData.get("id");
            console.log("id: " + id);

            const response = await fetch("/api/admin/store/register", {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content",
                    ),
                },
                body: formData,
            })
                .then((data) => data.json())
                .then((res) => {
                    console.log(res.message);
                    Swal.fire({
                        title: "Success",
                        text: res.message,
                        icon: "success",
                        confirmButtonText: "continue",
                    });
                    setTimeout(() => {
                        window.location.replace("/api/admin/create/login");
                    }, 3000);
                    admin_register.reset();
                })
                .catch((error) => {
                    this.validate.validateEmail(admin_email);
                    this.validate.validateName(admin_name);
                    this.validate.validatePassword(
                        password,
                        password_confirmation,
                    );
                    this.validate.error_reset();
                });
        });

        /*
        $(document).on("submit", "#admin_register", (e) => {
            e.preventDefault();
            let admin_name = $(this).find("#admin_name").val();
            let email = $(this).find("#email").val();
            let password = $(this).find("#password").val();
            let password_confirmation = $(this)
                .find("#password_confirmation")
                .val();

            console.log(password);
            console.log(password_confirmation);

            $.ajax({
                url: "/api/admin/store/register",
                method: "POST",
                headers: {
                    Accept: "application/json",
                },
                data: {
                    admin_name: admin_name,
                    email: email,
                    password: password,
                    password_confirmation: password_confirmation,
                },
                success: (response) => {
                    Swal.fire({
                        title: "Success",
                        text: response.message,
                        icon: "success",
                        confirmButtonText: "continue",
                    });
                    setTimeout(() => {
                        window.location.replace("/api/admin/create/login");
                    }, 3000);

                    $("#admin_register")[0].reset();
                },
                error: (xhr) => {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.admin_email) {
                            Swal.fire({
                                icon: "error",
                                title: "Email already exists",
                                text: admin_errors.email[0],
                            });
                        }
                    }
                    this.validate.validateEmail(admin_email, xhr);
                    this.validate.validateName(admin_name);
                    this.validate.validatePassword(
                        password,
                        password_confirmation,
                    );
                    this.validate.error_reset();
                },
            });
        });
        */
    }

    admin_login() {

        let admin_login = document.getElementById("admin_login");

        if (!admin_login) {
            return;
        }

        admin_login.addEventListener("submit", async (event) => {
            event.preventDefault();

            await fetch("/api/csrf-cookie", {
                method: "GET",
                xhrFields: {
                    withCredentials: true,
                },
            });
            let formData = new FormData(admin_login);
            let admin_email = formData.get("email");
            let password = formData.get("password");

            await fetch("/api/admin/store/login", {
                method: "POST",
                xhrFields: {
                    withCredentials: true,
                },
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content",
                    ),
                },
                body: formData,
            })
                .then((data) => data.json())
                .then((res) => {
                    Swal.fire({
                        title: "Success",
                        text: res.message,
                        icon: "success",
                        confirmButtonText: "continue",
                    });
                    setTimeout(() => {
                        window.location.replace("/admin/dashbord");
                    }, 2000);
                })
                .catch((error) => {
                    this.validate.login_validation(admin_email, password);
                    this.validate.error_reset();
                });
        });
        /*
        $(document).on("submit", "#admin_login", (e) => {
            e.preventDefault();
            let email = $(this).find("#email").val();
            let password = $(this).find("#password").val();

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
                    url: "/api/admin/store/login",
                    method: "POST",
                    xhrFields: {
                        withCredentials: true,
                    },
                    headers: {
                        Accept: "application/json",
                    },
                    data: { email: email, password: password },
                    success: (response) => {
                        $("#admin_login")[0].reset();
                        Swal.fire({
                            title: "Success",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "continue",
                        });
                        setTimeout(() => {
                            window.location.replace("/admin/dashbord");
                        }, 2000);
                    },
                    error: () => {
                        validate.login_validation(email, password);
                        validate.error_reset();
                    },
                });
            });
        });
        */
    }

    admin_logout() {
        let admin_logout = document.getElementById("admin_logout");

        if (!admin_logout) {
            return;
        }

        admin_logout.addEventListener("submit", async (event) => {
            event.preventDefault();

            await fetch("/api/admin/logout", {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content",
                    ),
                },
            }).then((res) => {
                Swal.fire({
                    title: "Success",
                    text: res.message,
                    icon: "success",
                    confirmButtonText: "continue",
                });
                setTimeout(() => {
                    window.location.replace("/api/admin/create/login");
                }, 2000);
            });
        });
        /*
        $(document).on("submit", "#admin_logout", (e) => {
            e.preventDefault();
            $.ajax({
                url: "/api/admin/logout",
                method: "POST",
                headers: {
                    Accept: "application/json",
                },
                success: function (response) {
                    setTimeout(() => {
                        window.location.replace("/api/admin/create/login");
                    }, 2000);
                    swal(response.message);
                },
            });
        });
        */
    }

    workout_Plan() {
        let workout_plan = document.getElementById("workout_plan");
        if (!workout_plan) {
            return;
        }

        workout_plan.addEventListener("submit", async (event) => {
            event.preventDefault();

            let formData = new FormData(workout_plan);
            let user_info_id = formData.get("userInfo_id");
            let workout_day = formData.get("workout_day");
            let duration = formData.get("duration");
            let plan_name = formData.get("plan_name");
            let difficulty = formData.get("difficulty");
            let workout_location = formData.get("workout_location");
            let tips = formData.get("tips");

            await fecth("/admin/store/workout-plan", {
                method: "POST",
                body: formData,
            })
                .then((data) => data.json())
                .then((res) => {
                    setTimeout(() => {
                        window.replace.location(
                            "admin/view/workout-plan/" + user_info_id,
                        );
                    }, 3000);
                    Swal.fire({
                        title: "Success",
                        text: res.message,
                        icon: "success",
                        confirmButtonText: "continue",
                    });
                    setTimeout(() => {
                        window.replace.location(
                            "admin/view/workout-plan/" + user_info_id,
                        );
                    }, 3000);
                })
                .catch((error) => {
                    this.adminValidation.workout_plan_error(
                        workout_day,
                        duration,
                        plan_name,
                        difficulty,
                        workout_location,
                        tips,
                    );
                    this.adminValidation.error_reset();
                });
        });

        /*
        $(document).on("submit", "#workout_plan", (e) => {
            e.preventDefault();
            let formData = new FormData(this);
            let user_info_id = formData.get("userInfo_id");
            let workout_day = formData.get("workout_day");
            let duration = formData.get("duration");
            let plan_name = formData.get("plan_name");
            let difficulty = formData.get("difficulty");
            let workout_location = formData.get("workout_location");
            let tips = formData.get("tips");

            $.ajax({
                url: "/admin/store/workout-plan",
                method: "Post",
                data: formData,
                processData: false,
                contentType: false,
                success: (response) => {
                    swal(response.message);
                    setTimeout(() => {
                        window.replace.location(
                            "admin/view/workout-plan/" + user_info_id,
                        );
                    }, 3000);
                },

                error: () => {
                    adminValidation.workout_plan_error(
                        workout_day,
                        duration,
                        plan_name,
                        difficulty,
                        workout_location,
                        tips,
                    );

                    adminValidation.error_reset();

                    setTimeout(() => {
                        $("#update_workout_plan")[0].reset();
                    }, 3000);
                },
            });
        });
        */
    }

    update_workout_plan() {
        let update_workout_plan = document.getElementById(
            "update_workout_plan",
        );

        if (!update_workout_plan) {
            return;
        }

        update_workout_plan.addEventListener("submit", async (event) => {
            event.preventDefault();

            let formData = new FormData(update_workout_plan);
            let user_info_id = formData.get("userInfo_id");
            let workout_day = formData.get("workout_day");
            let duration = formData.get("duration");
            let plan_name = formData.get("plan_name");
            let difficulty = formData.get("difficulty");
            let workout_location = formData.get("workout_location");
            let tips = formData.get("tips");

            Swal.fire({
                title: "Do you want to update this Wokrout-plan?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then(async (result) => {
                if (result.isConfirmed) {
                    await fetch("/admin/update/workout-plan", {
                        method: "PUT",
                        body: formData,
                    })
                        .then((data) => data.json())
                        .then((res) => {
                            setTimeout(() => {
                                window.location.replace(
                                    "admin/view/workout-plan/" + user_info_id,
                                );
                            }, 3000);
                        })
                        .catch((error) => {
                            this.adminValidation.workout_plan_error(
                                workout_day,
                                duration,
                                plan_name,
                                difficulty,
                                workout_location,
                                tips,
                            );
                            this.adminValidation.error_reset();
                            setTimeout(() => {
                                update_workout_plan.reset();
                            }, 3000);
                        });
                } else if (result.isDenied) {
                    Swal.fire("Changes are not saved", "", "info");
                }
            });
        });

        /*
        $(document).on("submit", "#update_workout_plan", (e) => {
            e.preventDefault();
            let formData = new FormData(this);

            let user_info_id = $(this).find("#userInfo_id").val();
            let workout_day = $(this).find("#workout_day").val();
            let duration = $(this).find("#duration").val();
            let plan_name = $(this).find("#plan_name").val();
            let difficulty = $(this).find("#difficulty").val();
            let workout_location = $(this).find("#workout_location").val();
            let tips = $(this).find("#tips").val();

            Swal.fire({
                title: "Do you want to update this Workout-plan?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/admin/update/workout-plan",
                        method: "PUT",
                        body: {
                            userInfo_id: user_info_id,
                            workout_day: workout_day,
                            duration: duration,
                            plan_name: plan_name,
                            difficulty: difficulty,
                            workout_location: workout_location,
                            tips: tips,
                        },
                        success: (response) => {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "continue",
                            });
                            setTimeout(() => {
                                window.location.replace(
                                    "/admin/view/workout-plan/" + user_info_id,
                                );
                            }, 3000);
                        },

                        error: () => {
                            this.adminValidation.workout_plan_error(
                                workout_day,
                                duration,
                                plan_name,
                                difficulty,
                                workout_location,
                                tips,
                            );
                            adminValidation.error_reset();
                            setTimeout(() => {
                                $("#workout_plan")[0].reset();
                            }, 3000);
                        },
                    });
                } else if (result.isDenied) {
                    Swal.fire("Changes are not saved", "", "info");
                }
            });
        });
        */
    }

    exercises() {
        let exercises = document.getElementById("exercise");
        if (!exercises) {
            return;
        }

        exercises.addEventListener("submit", async (event) => {
            event.preventDefault();

            let formData = new FormData(exercises);
            let workout_plan_id = formData.get("workout_plan_id");

            await fetch("/admin/store/exercise", {
                method: "POST",
                body: formData,
            })
                .then((data) => data.json())
                .then((res) => {
                    Swal.fire({
                        title: "Success",
                        text: res.message,
                        icon: "success",
                        confirmButtonText: "continue",
                    });
                    setTimeout(() => {
                        window.location.replace(
                            "/admin/view/exercise/" + workout_plan_id,
                        );
                    }, 3000);
                })
                .catch((error) => {
                    this.adminValidation.exercises_error(
                        exercise_name,
                        target_muscle,
                        basic_muscles,
                        sets,
                        reps,
                        rest_time,
                        weight,
                    );
                    this.adminValidation.exercise_error_reset();
                    setTimeout(() => {
                        exercises.reset();
                    }, 3000);
                });
        });

        /*
        $(document).on("submit", "#exercises", (e) => {
            e.preventDefault();
            let formData = new FormData(this);
            let workout_plan_id = formData.get("workout_plan_id");
            let exercise_name = formData.get("workout_plan_id");
            let target_muscle = formData.get("target_muscle");
            let basic_muscles = formData.get("basic_muscle");
            let sets = formData.get("sets");
            let reps = formData.get("reps");
            let rest_time = formData.get("rest_time");
            let weight = formData.get("weight");
            $.ajax({
                url: "/admin/store/exercise",
                method: "POST",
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
                    setTimeout(() => {
                        window.location.replace(
                            "/admin/view/exercise/" + workout_plan_id,
                        );
                    }, 3000);
                },
                error: () => {
                    adminValidation.exercises_error(
                        exercise_name,
                        target_muscle,
                        basic_muscles,
                        sets,
                        reps,
                        rest_time,
                        weight,
                    );
                    adminValidation.exercise_error_reset();
                    setTimeout(() => {
                        $("#exercises")[0].reset();
                    }, 3000);
                },
            });
        });
        */
    }

    update_exercises() {
        let update_exercises = document.getElementById("update_exercise");
        if (!update_exercises) {
            return;
        }

        update_exercises.addEventListener("submit", async (event) => {
            event.preventDefault();

            let formData = new FormData(update_exercises);
            let workout_plan_id = formData.get("workout_plan_id");

            Swal.fire({
                title: "Do you want to update this Exercise?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then(async (result) => {
                if (result.isConfirmed) {
                    await fetch("/admin/update/exercise", {
                        method: "PUT",
                        body: formData,
                    })
                        .then((data) => data.json())
                        .then((res) => {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "continue",
                            });
                            setTimeout(() => {
                                window.location.replace(
                                    "/admin/view/exercise/" + workout_plan_id,
                                );
                            }, 3000);
                        })
                        .catch((error) => {});
                } else if (result.isDenied) {
                    Swal.fire("Changes are not saved", "", "info");
                }
            });
        });
        /*
        $(document).on("submit", "#update_exercises", (e) => {
            e.preventDefault();
            let formData = new FormData(this);
            let workout_plan_id = $(this).find("#workout_plan_id").val();
            let exercise_name = $(this).find("#exercise_name").val();
            let target_muscle = $(this).find("#target_muscle").val();
            let basic_muscles = $(this).find("#basic_muscles").val();
            let sets = $(this).find("#sets").val();
            let reps = $(this).find("#reps").val();
            let rest_time = $(this).find("#rest_time").val();
            let weight = $(this).find("#weight").val();

            Swal.fire({
                title: "Do you want to update this Exercise?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then((result) => {
                if (result.isConfirmed)
                    $.ajax({
                        url: "/admin/update/exercise",
                        method: "PUT",
                        data: {
                            workout_plan_id: workout_plan_id,
                            exercise_name: exercise_name,
                            target_muscle: target_muscle,
                            basic_muscles: basic_muscles,
                            sets: sets,
                            reps: reps,
                            rest_time: rest_time,
                            weight: weight,
                        },
                        success: (response) => {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "continue",
                            });
                            setTimeout(() => {
                                window.location.replace(
                                    "/admin/view/exercise/" + workout_plan_id,
                                );
                            }, 3000);
                        },
                        /*
                    error: function () {
                        adminValidation.exercises_error(
                            workout_day,
                            target_muscle,
                            basic_muscles,
                            sets,
                            reps,
                            rest_time,
                            weight,
                        );
                        adminValidation.exercise_error_reset();
                        setTimeout(function () {
                            $("#exercises")[0].reset();
                        }, 3000);
                    },
                    
                    });
                else if (result.isDenied)
                    Swal.fire("Changes are not saved", "", "info");
            });
        });
        */
    }
    meal_plan() {
        let meal_plan = document.getElementById("meal_plan");
        if (!meal_plan) {
            return;
        }

        meal_plan.addEventListener("submit", async (event) => {
            event.preventDefault();

            let formData = new FormData(meal_plan);
            let userInfo_id = formData.get("userInfo_Id");

            await fetch("/admin/store/meal-plan", {
                method: "POST",
                body: formData,
            })
                .then((data) => data.json())
                .then((res) => {
                    Swal.fire({
                        title: "Success",
                        text: response.message,
                        icon: "success",
                        confirmButtonText: "continue",
                    });
                    setTimeout(() => {
                        window.location.replace(
                            "/admin/view/meal-plan/" + userInfo_id,
                        );
                    }, 3000);
                })
                .catch((error) => {
                    this.adminValidation.meal_plan_error(
                        meal_type,
                        calories,
                        protein,
                        fats,
                        carbs,
                    );
                });
        });
        /*
        $(document).on("submit", "#meal_plan", (e) => {
            e.preventDefault();
            let formData = new FormData(this);
            let userInfo_id = formData.get("userInfo_Id");
            let meal_type = formData.get("meal_type");
            let calories = formData.get("calories");
            let protein = formData.get("protein");
            let fats = formData.get("fats");
            let carbs = formData.get("carbs");
            $.ajax({
                url: "/admin/store/meal-plan",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: (response) => {
                    swal(response.message);
                    setTimeout(() => {
                        window.location.replace(
                            "/admin/view/meal-plan/" + userInfo_id,
                        );
                    }, 3000);
                },
                error: () => {
                    adminValidation.meal_plan_error(
                        meal_type,
                        calories,
                        protein,
                        fats,
                        carbs,
                    );
                    adminValidation.meal_plan_error_reset();
                    setTimeout(() => {
                        $("#meal_plan")[0].reset();
                    }, 3000);
                },
            });
        });
        */
    }

    update_meal_plan() {
        let update_meal_plan = document.getElementById("update_meal_plan");
        if (!update_meal_plan) {
            return;
        }

        update_meal_plan.addEventListener("submit", async (event) => {
            event.preventDefault();
            let formData = new FormData(update_meal_plan);

            Swal.fire({
                title: "Do you want to update this Meal-Plan?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then(async (result) => {
                if (result.isConfirmed) {
                    await fetch("/admin/update/meal-plan", {
                        method: "PUT",
                        body: formData,
                    })
                        .then((data) => data.json())
                        .then((res) => {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "continue",
                            });
                            setTimeout(() => {
                                window.location.replace(
                                    "/admin/view/meal-plan/" + userInfo_id,
                                );
                            }, 3000);
                        })
                        .catch((error) => {});
                } else if (result.isDenied) {
                    Swal.fire("Changes are not saved", "", "info");
                }
            });
        });
        /*b 
        $(document).on("submit", "#update_meal_plan", (e) => {
            e.preventDefault();
            let formData = new FormData(this);
            let userInfo_id = $(this).find("#userInfo_id").val();
            let meal_type = $(this).find("#meal_type").val();
            let calories = $(this).find("#calories").val();
            let protein = $(this).find("#protein").val();
            let fats = $(this).find("#fats").val();
            let carbs = $(this).find("#carbs").val();

            Swal.fire({
                title: "Do you want to update this Exercise?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then((result) => {
                if (result.isConfirmed)
                    $.ajax({
                        url: "/admin/update/meal-plan",
                        method: "PUT",
                        data: {
                            userInfo_id: userInfo_id,
                            meal_type: meal_type,
                            calories: calories,
                            protein: protein,
                            fats: fats,
                            carbs: carbs,
                        },
                        success: (response) => {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "continue",
                            });
                            setTimeout(() => {
                                window.location.replace(
                                    "/admin/view/meal-plan/" + userInfo_id,
                                );
                            }, 3000);
                        },
                    });
                else if (result.isDenied)
                    Swal.fire("Changes are not saved", "", "info");
            });
        });
        */
    }

    meals() {
        let meals = document.getElementById("meals");
        if (!meals) {
            return;
        }

        meals.addEventListener("submit", async (event) => {
            event.preventDefault();
            let formData = new FormData(meals);
            let meal_plan_id = formData.get("meal_plan_id");

            await fetch("/admin/store/meals", {
                method: "POST",
                body: formData,
            })
                .then((data) => data.json())
                .then((res) => {
                    Swal.fire({
                        title: "Success",
                        text: response.message,
                        icon: "success",
                        confirmButtonText: "continue",
                    });
                    setTimeout(() => {
                        window.location.replace(
                            "/admin/view/meal-plan/" + userInfo_id,
                        );
                    }, 3000);
                })
                .catch((error) => {
                    this.adminValidation.meal_error(
                        meal_name,
                        serving,
                        caches,
                        protein,
                        fats,
                        carbs,
                    );
                    setTimeout(() => {
                        meals.reset();
                    }, 3000);
                });
        });
        /*
        $(document).on("submit", "#meals", (e) => {
            e.preventDefault();
            let formData = new FormData(this);
            let meal_plan_id = formData.get("meal_plan_id");
            let meal_name = formData.get("meal_name");
            let serving = formData.get("serving");
            let calories = formData.get("calories");
            let protein = formData.get("protein");
            let fats = formData.get("fats");
            let carbs = formData.get("carbs");
            $.ajax({
                url: "/admin/store/meals",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: (response) => {
                    swal(response.message);
                    // setTimeout(function () {}, 3000);
                },
                error: () => {
                    adminValidation.meal_error(
                        meal_name,
                        serving,
                        caches,
                        protein,
                        fats,
                        carbs,
                    );
                    adminValidation.meal_error_reset();

                    setTimeout(() => {
                        $("#meals")[0].reset();
                    }, 3000);
                },
            });
        });
        */
    }

    update_meals() {
        let update_meals = document.getElementById("update_meals");
        if (!update_meals) {
            return;
        }
        update_meals.addEventListener("submit", async (event) => {
            event.preventDefault();

            let formData = new FormData(update_meals);
            let meal_plan_id = formData.get("meal_plan_id");

            Swal.fire({
                title: "Do you want to update this Meal?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then(async (result) => {
                if (result.isConfirmed) {
                    await fetch("/admin/update/meals", {
                        method: "PUT",
                        body: formData,
                    })
                        .then((data) => data.json())
                        .then((res) => {
                            Swal.fire({
                                title: "Success",
                                text: res.message,
                                icon: "success",
                                confirmButtonText: "continue",
                            });
                        })
                        .catch((error) => {});
                } else if (result.isDenied) {
                    Swal.fire("Changes are not saved", "", "info");
                }
            });
        });
        /*
        $(document).on("submit", "#update_meals", (e) => {
            e.preventDefault();
            let meal_plan_id = $(this).find("#meal_plan_id").val();
            let meal_name = $(this).find("#meal_name").val();
            let serving = $(this).find("#serving").val();
            let calories = $(this).find("#calories").val();
            let protein = $(this).find("#protein").val();
            let fats = $(this).find("#fats").val();
            let carbs = $(this).find("#carbs").val();

            Swal.fire({
                title: "Do you want to update this Exercise?",
                showDenyButton: true,
                confirmButtonText: "Update",
                denyButtonText: `Don't Update`,
            }).then((result) => {
                if (result.isConfirmed)
                    $.ajax({
                        url: "/admin/update/meals",
                        method: "PUT",
                        data: {
                            meal_plan_id: meal_plan_id,
                            meal_name: meal_name,
                            serving: serving,
                            calories: calories,
                            protein: protein,
                            fats: fats,
                            carbs: carbs,
                        },
                        success: (response) => {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "continue",
                            });
                            // setTimeout(function () {}, 3000);
                        },
                    });
                else if (result.isDenied)
                    Swal.fire("Changes are not saved", "", "info");
            });
        });
        */
    }

    deleteUser() {
        let deleteUser = document.querySelectorAll(".deleteUser");

        if (!deleteUser) {
            return;
        }

        for (let delete_user of deleteUser) {
            delete_user.addEventListener("submit", async (event) => {
                event.preventDefault();

                let formData = new FormData(delete_user);

                let id = formData.get("id");
                console.log("id: " + id);

                const response = await fetch("/admin/delete/user/" + id, {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content",
                        ),
                    },
                })
                    .then((res) => res.json())
                    .then((data) => {
                        this.fetchData.fetchData();
                        console.log(data.message);
                        swal(data.message);
                    });
            });
        }
    }
}
export default admins;

let admin_section = new admins();

admin_section.register();
admin_section.admin_login();
admin_section.admin_logout();
admin_section.workout_Plan();
admin_section.update_workout_plan();
admin_section.exercises();
admin_section.update_exercises();
admin_section.meal_plan();
admin_section.meals();
admin_section.update_meals();
admin_section.deleteUser();
