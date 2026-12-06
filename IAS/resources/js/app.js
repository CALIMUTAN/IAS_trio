import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

const authPanel = document.querySelector("body > div > div:last-child");
const isAuthPage = document.querySelector(
    'form[action*="login"], form[action*="forgot-password"], form[action*="register"]',
);

if (authPanel && isAuthPage) {
    authPanel.classList.add("auth-panel-flip-in");
}

document.addEventListener("click", (event) => {
    const link = event.target.closest(
        'a[href*="forgot-password"], a[href*="login"], a[href*="register"]',
    );

    if (
        !link ||
        !authPanel ||
        event.button !== 0 ||
        event.ctrlKey ||
        event.metaKey ||
        event.shiftKey ||
        event.altKey
    ) {
        return;
    }

    event.preventDefault();
    authPanel.classList.add("auth-panel-flip-out");

    setTimeout(() => {
        window.location.href = link.href;
    }, 300);
});
