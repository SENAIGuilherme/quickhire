// Menu Toggle para mobile e desktop
document.addEventListener('DOMContentLoaded', function() {
    // Menu mobile (novo)
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
            
            // Animar ícone do botão
            const icon = mobileMenuToggle.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        });
        
        // Fechar menu ao clicar em um link
        const mobileMenuLinks = mobileMenu.querySelectorAll('a');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });
        
        // Fechar menu ao redimensionar para desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) { // md breakpoint
                mobileMenu.classList.add('hidden');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

    // Menu hambúrguer antigo (sidebar da home)
    const menuToggle = document.getElementById('menuToggle');
    const hamburgerMenu = document.getElementById('hamburgerMenu');
    const closeMenu = document.getElementById('closeMenu');
    const menuOverlay = document.getElementById('menuOverlay');

    function openSidebarMenu() {
        if (hamburgerMenu) {
            hamburgerMenu.style.transform = 'translateX(0)';
        }
        if (menuOverlay) {
            menuOverlay.classList.add('active');
        }
    }

    function closeSidebarMenu() {
        if (hamburgerMenu) {
            hamburgerMenu.style.transform = 'translateX(-100%)';
        }
        if (menuOverlay) {
            menuOverlay.classList.remove('active');
        }
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', openSidebarMenu);
    }

    if (closeMenu) {
        closeMenu.addEventListener('click', closeSidebarMenu);
    }

    if (menuOverlay) {
        menuOverlay.addEventListener('click', closeSidebarMenu);
    }

    // Fechar menu ao clicar fora dele
    if (hamburgerMenu) {
        document.addEventListener('click', function(event) {
            const isClickInsideMenu = hamburgerMenu.contains(event.target);
            const isClickOnToggle = menuToggle && menuToggle.contains(event.target);
            const isClickOnOverlay = menuOverlay && menuOverlay.contains(event.target);
            
            if (!isClickInsideMenu && !isClickOnToggle && !isClickOnOverlay) {
                const menuRect = hamburgerMenu.getBoundingClientRect();
                if (menuRect.left >= 0) { // Menu está visível
                    closeSidebarMenu();
                }
            }
        });
    }
});
