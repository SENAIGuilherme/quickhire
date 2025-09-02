## QuickHire - Plataforma de Vagas e Recrutamento

QuickHire é uma aplicação web desenvolvida em Laravel (PHP) para facilitar o processo de recrutamento, divulgação de vagas e gestão de candidatos. O sistema é responsivo, oferecendo uma experiência otimizada tanto para desktop quanto para dispositivos móveis.

### Funcionalidades principais
- Cadastro e autenticação de usuários (admin, contratante, candidato)
- Publicação, edição e exclusão de vagas de emprego
- Dashboard para contratantes e administradores
- Sistema de notificações em tempo real
- Menu lateral completo e menu mobile responsivo
- Busca de vagas e usuários
- Perfil de usuário com avatar e informações
- Modo escuro (dark mode)
- Gerenciamento de candidaturas e comentários

### Tecnologias utilizadas
- Laravel Framework (PHP)
- Blade (templates)
- MySQL/SQLite
- JavaScript (menu responsivo, interações)
- CSS (layout responsivo, animações)

### Estrutura do projeto
- `app/` - Lógica de negócio, modelos, controllers
- `resources/views/` - Templates Blade para as páginas
- `public/` - Arquivos públicos (CSS, JS, imagens)
- `routes/` - Rotas web e API
- `database/` - Migrations, seeders, factories

### Como usar
1. Instale as dependências com `composer install` e `npm install`
2. Configure o arquivo `.env` com suas credenciais
3. Execute as migrations: `php artisan migrate`
4. Inicie o servidor: `php artisan serve`

### Responsividade
O sistema adapta menus, navegação e layout para diferentes tamanhos de tela, mantendo todas as funcionalidades acessíveis em mobile e desktop.

### Licença
MIT
