// Dark mode toggle functionality
document.addEventListener("DOMContentLoaded", function () {
    const darkModeToggle = document.getElementById("darkModeToggle");
    const darkModeToggleMobile = document.getElementById("darkModeToggleMobile");
    const darkModeToggleSidebar = document.getElementById("darkModeToggleSidebar");
    const darkModeTextMobile = document.getElementById("darkModeTextMobile");
    const darkModeTextSidebar = document.getElementById("darkModeTextSidebar");
    const body = document.body;

    // Function to update all buttons
    function updateDarkModeButtons(isDarkMode) {
        // Desktop button
        if (darkModeToggle) {
            darkModeToggle.innerHTML = isDarkMode 
                ? '<i class="fas fa-sun text-xl"></i>' 
                : '<i class="fas fa-moon text-xl"></i>';
        }
        
        // Mobile header button
        if (darkModeToggleMobile) {
            const icon = darkModeToggleMobile.querySelector('i');
            if (icon) {
                icon.className = isDarkMode ? 'fas fa-sun mr-3' : 'fas fa-moon mr-3';
            }
        }
        
        if (darkModeTextMobile) {
            darkModeTextMobile.textContent = isDarkMode ? 'Modo Claro' : 'Modo Escuro';
        }
        
        // Sidebar button
        if (darkModeToggleSidebar) {
            const sidebarIcon = darkModeToggleSidebar.querySelector('i');
            if (sidebarIcon) {
                sidebarIcon.className = isDarkMode ? 'fas fa-sun mr-3 text-blue-400' : 'fas fa-moon mr-3 text-blue-400';
            }
        }
        
        if (darkModeTextSidebar) {
            darkModeTextSidebar.textContent = isDarkMode ? 'Modo Claro' : 'Modo Escuro';
        }
    }

    // Function to toggle dark mode
    function toggleDarkMode() {
        body.classList.toggle("dark-mode");
        const isDarkMode = body.classList.contains("dark-mode");
        
        // Save user preference
        localStorage.setItem("darkMode", isDarkMode ? "enabled" : "disabled");
        
        // Update all buttons
        updateDarkModeButtons(isDarkMode);
    }

    // Always check for saved user preference and apply it
    if (localStorage.getItem("darkMode") === "enabled") {
        body.classList.add("dark-mode");
        updateDarkModeButtons(true);
    } else {
        updateDarkModeButtons(false);
    }

    // Add event listeners for all buttons
    if (darkModeToggle) {
        darkModeToggle.addEventListener("click", toggleDarkMode);
    }
    
    if (darkModeToggleMobile) {
        darkModeToggleMobile.addEventListener("click", toggleDarkMode);
    }
    
    if (darkModeToggleSidebar) {
        darkModeToggleSidebar.addEventListener("click", toggleDarkMode);
    }
});
