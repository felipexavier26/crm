# Mini-CRM — Gerenciamento de Departamentos

## Descrição

Este projeto é um sistema completo de gerenciamento de departamentos, desenvolvido como um mini-CRM. Ele permite <b> listar, criar, editar e excluir departamentos</b>, organizados em uma estrutura hierárquica em forma de árvore — onde cada departamento pode conter subdepartamentos.
A aplicação foi construída com <b>Laravel no backend e Vue 3 no frontend</b>, oferecendo uma interface moderna, responsiva e integrada via API. O sistema também inclui notificações elegantes com <b>SweetAlert2</b>, garantindo uma experiência de usuário fluida e intuitiva.

## Tecnologias Utilizadas

- **Backend:** Laravel 10
- **Frontend:** Vue3t
- **Estilização e Notificações** Tailwind CSS + SweetAlert
- **Banco de Dados** MySQL
- **- Ambiente de Desenvolvimento:** Docker 

## Ambiente Necessário

- **PHP:** >= 8.0 
- **Composer:** (para gerenciar dependências do PHP)
- **PostgreSQL:** >= 18.x
- **MySQL:** >= 8.x
- **Docker:**  (para ambiente containerizado)

## Instruções de Instalação

### Backend (Laravel)

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/felipexavier26/crm.git

2. **Navegue até o diretório do projeto:**
   ```bash
   cd crm

3. **- Instale as dependências do Laravel**
   ```bash
   composer install

4. **- Crie o arquivo .env e configure o banco**
   ```bash
   cp .env.example .env

5. **- Execute as migrações e populadores**
   ```bash
    php artisan migrate
    php artisan db:seed

6. **Inicie o servidor Laravel:**
   ```bash
   php artisan serve
  
7. **Inicie o servidor Front-end:**
   ```bash
    npm install

8. **Inicie o servidor Front-end:**
   ```bash
    npm run dev



<br><br><br>
