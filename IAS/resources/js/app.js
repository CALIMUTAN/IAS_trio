import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

const passwordInput = document.getElementById("password");
const togglePasswordButton = document.getElementById("togglePassword");
const showPasswordIcon = document.getElementById("showPasswordIcon");
const hidePasswordIcon = document.getElementById("hidePasswordIcon");

if (passwordInput && togglePasswordButton) {
    togglePasswordButton.addEventListener("click", () => {
        const showPassword = passwordInput.type === "password";

        passwordInput.type = showPassword ? "text" : "password";
        togglePasswordButton.setAttribute(
            "aria-label",
            showPassword ? "Hide password" : "Show password",
        );
        togglePasswordButton.setAttribute("aria-pressed", String(showPassword));

        showPasswordIcon?.classList.toggle("hidden", showPassword);
        hidePasswordIcon?.classList.toggle("hidden", !showPassword);
    });
}

