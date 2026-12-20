document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-toggle-password]").forEach((button) => {
        const targetId = button.getAttribute("data-toggle-password");
        const input = document.getElementById(targetId);

        if (!input) {
            return;
        }

        button.addEventListener("click", () => {
            const isPassword = input.type === "password";
            input.type = isPassword ? "text" : "password";
            button.textContent = isPassword ? "Hide" : "Show";
        });
    });
});
