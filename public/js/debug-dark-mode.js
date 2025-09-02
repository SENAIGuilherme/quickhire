// Script de debug para modo escuro
console.log('=== DEBUG MODO ESCURO ===');

document.addEventListener("DOMContentLoaded", function () {
    console.log('DOM carregado');
    
    // Verificar se os elementos existem
    const darkModeToggle = document.getElementById("darkModeToggle");
    const darkModeToggleMobile = document.getElementById("darkModeToggleMobile");
    const darkModeToggleSidebar = document.getElementById("darkModeToggleSidebar");
    const darkModeTextMobile = document.getElementById("darkModeTextMobile");
    const darkModeTextSidebar = document.getElementById("darkModeTextSidebar");
    
    console.log('Elementos encontrados:');
    console.log('- darkModeToggle:', darkModeToggle);
    console.log('- darkModeToggleMobile:', darkModeToggleMobile);
    console.log('- darkModeToggleSidebar:', darkModeToggleSidebar);
    console.log('- darkModeTextMobile:', darkModeTextMobile);
    console.log('- darkModeTextSidebar:', darkModeTextSidebar);
    
    // Verificar localStorage
    console.log('localStorage darkMode:', localStorage.getItem("darkMode"));
    
    // Verificar classe do body
    console.log('Body possui dark-mode?', document.body.classList.contains("dark-mode"));
    
    // Adicionar listener de teste no botão mobile
    if (darkModeToggleMobile) {
        darkModeToggleMobile.addEventListener('click', function() {
            console.log('Botão mobile clicado!');
        });
    }
    
    if (darkModeToggleSidebar) {
        darkModeToggleSidebar.addEventListener('click', function() {
            console.log('Botão sidebar clicado!');
        });
    }
});

console.log('Script de debug carregado');
