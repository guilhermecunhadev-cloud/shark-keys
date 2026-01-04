$7keys - Loja de Keys Steam (PHP)

Requisitos
- PHP 8+
- MySQL/MariaDB
- Servidor local (XAMPP recomendado). Coloque o projeto em `htdocs/sitepro`.

Instalação rápida
1) Crie um banco de dados vazio (ex.: `sitepro`).
2) Copie `config/app.example.php` para `config/app.php` e configure as credenciais do DB.
3) Acesse `http://localhost/sitepro/migrate.php` uma vez para gerar as tabelas e o usuário admin padrão.
   - Admin padrão: email `admin@sitepro.local` / senha `admin123` (altere depois).
4) Acesse `http://localhost/sitepro/seed-products.php` para adicionar produtos de exemplo.
5) Acesse `http://localhost/sitepro/`.

Estrutura
- `config/` configs e conexão
- `includes/` cabeçalho/rodapé e utilitários
- `assets/` CSS/JS/imagens
- `auth/` login/registro/logout
- `admin/` painel administrativo
- `pages/` páginas públicas

Tecnologias Utilizadas
- PHP Puro (sem framework MVC)
- PDO para banco de dados MySQL
- CSS Vanilla com variáveis customizadas
- JavaScript Vanilla
- Google Fonts (Inter)

Segurança
- Senhas com `password_hash`
- Prepared statements (PDO)
- CSRF token em formulários sensíveis

Tema
- Toggle claro/escuro com CSS variables persistido em `localStorage`
- Ícones de chave animados no fundo
- Transições suaves e efeitos hover

