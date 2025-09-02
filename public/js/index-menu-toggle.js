document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('indexMenuToggle');
    const hamburgerMenu = document.getElementById('indexHamburgerMenu');
    const menuClose = document.getElementById('indexMenuClose');
    const menuOverlay = document.getElementById('indexMenuOverlay');

    // Função para abrir o menu
    function openMenu() {
        hamburgerMenu.classList.remove('-translate-x-full');
        hamburgerMenu.classList.add('translate-x-0');
        menuOverlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Função para fechar o menu
    function closeMenu() {
        hamburgerMenu.classList.add('-translate-x-full');
        hamburgerMenu.classList.remove('translate-x-0');
        menuOverlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Event listeners
    if (menuToggle) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            openMenu();
        });
    }

    if (menuClose) {
        menuClose.addEventListener('click', function(e) {
            e.preventDefault();
            closeMenu();
        });
    }

    if (menuOverlay) {
        menuOverlay.addEventListener('click', function() {
            closeMenu();
        });
    }

    // Fechar menu com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMenu();
        }
    });

    // Fechar menu ao clicar em links (exceto dropdown)
    const menuLinks = hamburgerMenu?.querySelectorAll('a');
    if (menuLinks) {
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Pequeno delay para permitir a navegação
                setTimeout(closeMenu, 100);
            });
        });
    }
});