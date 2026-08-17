class UsershowHidePassword {
    password() {
        let showHide = document.getElementById("show_hide");

        if (!showHide) return;

        showHide.addEventListener("click", (event) => {
            event.preventDefault();
            let password = document.getElementById("password");
            if (password.type == "password") {
                return (password.type = "text");
            } else {
                return (password.type = "password");
            }
        });
    }

    confirm_password() {
        let showHideRegister = document.getElementById("show_hide_reg");

        if (!showHideRegister) return;

        showHideRegister.addEventListener("click", (event) => {
            event.preventDefault();
            let password_confirmation = document.getElementById(
                "password_confirmation",
            );
            if (password_confirmation.type == "password") {
                return (password_confirmation.type = "text");
            } else {
                return (password_confirmation.type = "password");
            }
        });
    }
}

UsershowHidePassword = new UsershowHidePassword();
UsershowHidePassword.password();
UsershowHidePassword.confirm_password();
export default UsershowHidePassword;
