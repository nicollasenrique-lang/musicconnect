Music Connect - Projeto (local)
================================

O que foi criado:
- Estrutura de projeto pronta para rodar localmente (XAMPP/WAMP).
- Linguagens: HTML, CSS, JavaScript (front), PHP (back) e MySQL (banco).
- Estética: Tema escuro com acentos em roxo/amarelo inspirado nas telas enviadas.

Arquivos e pastas principais:
- index.php -> landing page
- css/style.css -> estilos (tema escuro neon simplificado)
- js/app.js -> pequenas interações front-end
- includes/db.php -> conexão PDO com MySQL
- includes/auth.php -> helpers de autenticação
- pages/register.php -> formulário de registro (artist/contractor)
- pages/login.php -> formulário de login (usa sessão)
- pages/dashboard.php -> feed de recomendações / links
- pages/proposals.php -> criar e listar propostas (CRUD inicial)
- pages/profile.php -> perfil do usuário
- admin.php -> painel simples para administradores
- sql/music_connect.sql -> script SQL para criar o banco e tabelas
- music_connect.zip -> este arquivo (compactado do projeto)

Como usar (local XAMPP/WAMP):
1. Copie a pasta 'music_connect' para a pasta 'htdocs' (XAMPP) ou 'www' (WAMP).
2. Importe o arquivo sql/music_connect.sql no seu MySQL (pode usar phpMyAdmin).
3. Ajuste credenciais em includes/db.php se necessário.
4. Acesse via http://localhost/music_connect/ no navegador.

Observações:
- Este projeto é um protótipo com foco no front e estrutura básica de backend.
- Não é produção: falhas de segurança e validação precisam ser adicionadas para produção.
- Se quiser, posso:
  * Adicionar upload de imagens, perfil completo, agenda interativa (calendário).
  * Melhorar autenticação (tokens, reset de senha por email).
  * Transformar em API + frontend React.
