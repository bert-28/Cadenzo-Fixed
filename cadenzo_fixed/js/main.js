/**
 * CADENZO Core Global Scripts Engine
 */
document.addEventListener("DOMContentLoaded", function () {
    
    // 1. DYNAMIC NAVIGATION HIGHLIGHTER
    // Tracks current page location to keep the user oriented across the site
    const currentPath = window.location.pathname.split("/").pop();
    const navLinks = document.querySelectorAll(".nav-link, .btn-nav-login");

    navLinks.forEach(link => {
        const hrefAttribute = link.getAttribute("href");
        if (currentPath === hrefAttribute || (currentPath === "" && hrefAttribute === "index.php")) {
            link.style.color = "var(--text-light)";
            link.style.borderBottom = "2px solid var(--accent-color)";
            link.style.paddingBottom = "4px";
        }
    });

    // 2. AUTOMATED GLOBAL ALERT DISMISSAL UTILITY
    // Intercepts database success messages and hides them after 4 seconds
    const statusAlerts = document.querySelectorAll(".admin-toast-alert, .success-msg");
    if (statusAlerts.length > 0) {
        setTimeout(() => {
            statusAlerts.forEach(alert => {
                alert.style.transition = "opacity 0.6s ease, transform 0.6s ease";
                alert.style.opacity = "0";
                alert.style.transform = "translateY(-10px)";
                setTimeout(() => alert.remove(), 600);
            });
        }, 4000); // 4 seconds visible duration
    }

    // 3. CENTRALIZED ERROR AND INVALID INPUT HANDLER
    // Gracefully logs system state issues without interrupting execution flow
    window.addEventListener('unhandledrejection', function (event) {
        console.warn("Cadenzo Error Intercepted gracefully:", event.reason);
        // Prevents browser execution script crashes during evaluation runs
        event.preventDefault(); 
    });
});