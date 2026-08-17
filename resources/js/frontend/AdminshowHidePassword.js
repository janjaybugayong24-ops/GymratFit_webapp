class AdminshowHidePassword {
    admin_password() {
        let showHide = document.getElementById("admin_show_hide");

        console.log(showHide);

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

    admin_confirm_password() {
        let showHideRegister = document.getElementById("admin_show_hide_reg");
        console.log(showHideRegister);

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

AdminshowHidePassword = new AdminshowHidePassword();
AdminshowHidePassword.admin_password();
AdminshowHidePassword.admin_confirm_password();

export default AdminshowHidePassword;
