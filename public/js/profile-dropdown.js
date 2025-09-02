document.addEventListener('DOMContentLoaded', function() {
    const profileDropdown = document.getElementById('profileDropdown');
    const dropdownMenu = document.getElementById('dropdownMenu');
    
    if (profileDropdown && dropdownMenu) {
        let hideTimeout;
        let isDropdownVisible = false;
        
        // Função para mostrar o dropdown
        function showDropdown() {
            clearTimeout(hideTimeout);
            isDropdownVisible = true;
            dropdownMenu.classList.remove('opacity-0', 'pointer-events-none');
            dropdownMenu.classList.add('opacity-100', 'pointer-events-auto');
        }
        
        // Função para esconder o dropdown com delay
        function hideDropdown() {
            hideTimeout = setTimeout(() => {
                isDropdownVisible = false;
                dropdownMenu.classList.remove('opacity-100', 'pointer-events-auto');
                dropdownMenu.classList.add('opacity-0', 'pointer-events-none');
            }, 500); // Delay de 500ms antes de esconder
        }
        
        // Função para cancelar o hide
        function cancelHide() {
            clearTimeout(hideTimeout);
        }
        
        // Eventos para o botão do perfil
        profileDropdown.addEventListener('mouseenter', showDropdown);
        profileDropdown.addEventListener('mouseleave', hideDropdown);
        
        // Eventos para o menu dropdown
        dropdownMenu.addEventListener('mouseenter', function() {
            cancelHide();
            showDropdown();
        });
        dropdownMenu.addEventListener('mouseleave', hideDropdown);
        
        // Toggle dropdown ao clicar no perfil
        profileDropdown.addEventListener('click', function(e) {
            e.preventDefault();
            if (isDropdownVisible) {
                clearTimeout(hideTimeout);
                isDropdownVisible = false;
                dropdownMenu.classList.remove('opacity-100', 'pointer-events-auto');
                dropdownMenu.classList.add('opacity-0', 'pointer-events-none');
            } else {
                showDropdown();
            }
        });
        
        // Fechar dropdown ao clicar fora
        document.addEventListener('click', function(event) {
            if (!profileDropdown.contains(event.target) && !dropdownMenu.contains(event.target)) {
                clearTimeout(hideTimeout);
                isDropdownVisible = false;
                dropdownMenu.classList.remove('opacity-100', 'pointer-events-auto');
                dropdownMenu.classList.add('opacity-0', 'pointer-events-none');
            }
        });
    }
});