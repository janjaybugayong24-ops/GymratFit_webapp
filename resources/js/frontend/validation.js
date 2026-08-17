class validation {
    constructor() {
        this.email_error = document.getElementById("email_error");
        this.name_error = document.getElementById("name_error");
        this.password_error = document.getElementById("password_error");
        this.confirm_password_error = document.getElementById(
            "confirm_password_error",
        );

        this.firstname_error = document.getElementById("firstname_error");
        this.lastname_error = document.getElementById("lastname_error");
        this.age_error = document.getElementById("age_error");
        this.gender_error = document.getElementById("gender_error");
        this.phone_number_error = document.getElementById("phone_number_error");
        this.body_fat_error = document.getElementById("body_fat_error");
        this.body_type_error = document.getElementById("body_type_error");
        this.height_error = document.getElementById("height_error");
        this.weight_error = document.getElementById("weight_error");
        this.experience_type_error = document.getElementById(
            "experience_type_error",
        );
        this.activity_type_error = document.getElementById(
            "activity_type_error",
        );
        this.profile_photo_error = document.getElementById(
            "profile_photo_error",
        );
        this.physique_photo_error = document.getElementById(
            "physique_photo_error",
        );

        this.goal_error = document.getElementById("goal_error");
        this.reason_error = document.getElementById("reason_error");
    }

    error_reset() {
        setTimeout(() => {
            if (this.email_error) {
                this.email_error.textContent = "";
            }
            if (this.password_error) {
                password_error.textContent = "";
            }
            if (this.name_error) {
                name_error.textContent = "";
            }
            if (this.confirm_password_error) {
                this.confirm_password_error.textContent = "";
            }
        }, 5000);
    }

    information_error_reset() {
        setTimeout(() => {
            if (this.firstname_error) {
                this.firstname_error.textContent = "";
            }
            if (this.lastname_error) {
                this.lastname_error.textContent = "";
            }

            if (this.profile_photo_error) {
                this.profile_photo_error.textContent = "";
            }
            if (this.physique_photo_error) {
                this.physique_photo_error.textContent = "";
            }
            if (this.age_error) {
                this.age_error.textContent = "";
            }
            if (this.gender_error) {
                this.gender_error.textContent = "";
            }

            if (this.phone_number_error) {
                this.phone_number_error.textContent = "";
            }

            if (this.body_type_error) {
                this.body_type_error.textContent = "";
            }
            if (this.body_fat_error) {
                this.body_fat_error.textContent = "";
            }

            if (this.height_error) {
                this.height_error.textContent = "";
            }

            if (this.weight_error) {
                this.weight_error.textContent = "";
            }

            if (this.experience_type_error) {
                this.experience_type_error.textContent = "";
            }

            if (this.activity_type_error) {
                this.activity_type_error.textContent = "";
            }
        }, 5000);
    }

    fitnessGoal_error(goal, reason) {
        let isValid = true;
        if (!goal) {
            this.goal_error.textContent = "Goal field is required";
            isValid = false;
        }

        if (reason === "") {
            this.reason_error.textContent = "Reason field is required";
            isValid = false;
        }

        return isValid;
    }

    fitnessGaol_error_reset() {
        setTimeout(() => {
            if (this.goal_error) {
                this.goal_error.textContent = "";
            }
            if (this.reason_error) {
                this.reason_error.textContent = "";
            }
        }, 5000);
    }

    validateEmail(email_value, xhr) {
        
        if (xhr.status === 422) {
            let errors = xhr.responseJSON.errors;

            if (email_value === "") {
                this.email_error.textContent = "Email field is required";
                return false;
            }

            if (errors.email) {
                this.email_error.textContent = "The Email Already Been Taken";
                return false;
            }

            let email_regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email_regex.test(email_value)) {
                this.email_error.textContent =
                    "Invalid email. please enter: sample@gmail.com";
                return false;
            }
            return true;
        }
    }

    validateName(name) {
        if (name === "") {
            this.name_error.textContent = "Name field is required";
            return false;
        } else if (name.length > 100) {
            this.name_error.textContent = "Max character is 100 only.";
            return false;
        }

        return true;
    }

    validatePassword(password, confirm_password) {
        const password_regex =
            /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()\-+.]).{8,20}$/;

        if (password === "") {
            this.password_error.textContent = "Password field is required";
            return false;
        } else if (!password_regex.test(password)) {
            this.password_error.textContent =
                "Invalid password, example:ABCd123*";
            return false;
        }

        if (confirm_password === "") {
            this.confirm_password_error.textContent =
                "Confirm password field is required";
            return false;
        } else if (confirm_password !== password) {
            this.confirm_password_error.textContent =
                "The password field confirmation does not match.";
            return false;
        }

        if (password.length < 8) {
            this.password_error.textContent =
                "Minimum 8 password characters only.";
            return false;
        } else if (password.length > 20) {
            this.password_error.textContent =
                "Maximum 20 password characters only.";
            return false;
        }
        return true;
    }

    login_validation(email, password) {
        let email_regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email === "") {
            this.email_error.textContent = "Email field is required";

            return false;
        }

        if (!email_regex.test(email)) {
            this.email_error.textContent = "Invalid Email";
            return false;
        }

        if (password === "") {
            this.password_error.textContent = "Password field is required";
            return false;
        }

        return true;
    }

    validate_info(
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
    ) {
        let isValid = true;

        if (this.firstname === "") {
            this.firstname_error.textContent = "Firstame field is required";
            isValid = false;
        } else if (firstname.length > 50) {
            this.firstname_error.textContent =
                "Firstname Max character is 50 only.";
            isValid = false;
        }

        if (lastname === "") {
            this.lastname_error.textContent = "Lastname field is required";
            isValid = false;
        } else if (lastname.length > 50) {
            this.lastname_error.textContent =
                "Lastname Max character is 50 only.";
            isValid = false;
        }

        if (profile_photo === "") {
            this.profile_photo_error.textContent =
                "Profile photo field is required";
            isValid = false;
        }

        if (physique_photo === "") {
            this.physique_photo_error.textContent =
                "Physique photo field is required";
            isValid = false;
        }

        if (!age) {
            this.age_error.textContent = "Age field is required";
            isValid = false;
        } else if (isNaN(age)) {
            this.age_error.textContent = "Age field must be a number: 19";
            isValid = false;
        }

        if (!gender) {
            this.gender_error.textContent = "Gender field is required";
            isValid = false;
        }

        let phone_number_regex = /^09\d{9}$/;

        if (!phone_number) {
            this.phone_number_error.textContent =
                "Phone number field is required";
            isValid = false;
        } else if (!phone_number_regex.test(phone_number)) {
            this.phone_number_error.textContent =
                "Invalid Phone number, sample: 09215667089";
            isValid = false;
        }

        if (!body_type) {
            this.body_type_error.textContent = "Body type field is required";
            isValid = false;
        }

        let decimal_regex = /^-?\d*\.?\d+$/;

        if (!height) {
            this.height_error.textContent = "Height field is required";
            isValid = false;
        } else if (!decimal_regex.test(height)) {
            this.height_error.textContent = "Invalid height, sample: 175.0";
            isValid = false;
        }

        if (!weight) {
            this.weight_error.textContent = "Weight field is required";
            isValid = false;
        } else if (!decimal_regex.test(weight)) {
            this.weight_error.textContent = "Invalid weight, sample: 70.9";
            isValid = false;
        }

        if (!body_fat) {
            this.body_fat_error.textContent = "Body fat field is required";
            isValid = false;
        } else if (!decimal_regex.test(body_fat)) {
            this.body_fat_error.textContent = "Invalid Body fat, sample: 5.0";
            isValid = false;
        }

        if (!experience_type) {
            this.experience_type_error.textContent =
                "Experience type field is required";
            isValid = false;
        }

        if (!activity_type) {
            this.activity_type_error.textContent =
                "Activity type field is required";
            isValid = false;
        }

        return isValid;
    }
}

export default validation;
