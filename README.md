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

<img width="1915" height="866" alt="Captura de tela 2025-09-30 110723" src="https://github.com/user-attachments/assets/4d8f6c9c-3030-4950-8a0e-6ef678e6b310" />
<img width="1888" height="861" alt="Captura de tela 2025-09-30 110754" src="https://github.com/user-attachments/assets/dd11ac87-a23d-4053-ba87-0b43d7b75427" />
<img width="1915" height="860" alt="Captura de tela 2025-09-30 110819" src="https://github.com/user-attachments/assets/4c024e3a-f138-493e-841b-b94854cf8e6f" />
<img width="1895" height="862" alt="Captura de tela 2025-09-30 110901" src="https://github.com/user-attachments/assets/d733a248-961f-4a6e-b977-312708701a5f" />
<img width="1901" height="861" alt="Captura de tela 2025-09-30 110933" src="https://github.com/user-attachments/assets/71c89bf5-2dd3-4d8c-bb59-4a9eb562145d" />
<img width="1901" height="865" alt="Captura de tela 2025-09-30 110959" src="https://github.com/user-attachments/assets/5469815f-4e93-40ee-99dc-2054248d3631" />
<img width="1902" height="866" alt="Captura de tela 2025-09-30 111021" src="https://github.com/user-attachments/assets/f0f19cd9-b459-4358-9192-3bdbe23d4fc3" />
<img width="1908" height="865" alt="Captura de tela 2025-09-30 111037" src="https://github.com/user-attachments/assets/ee160f0c-72bd-468b-8075-68cf2b25f083" />
<img width="1906" height="860" alt="Captura de tela 2025-09-30 111055" src="https://github.com/user-attachments/assets/ee3c9d2c-81ca-4b9c-82c0-acb4da30014f" />
<img width="1913" height="862" alt="Captura de tela 2025-09-30 111116" src="https://github.com/user-attachments/assets/cd145c59-d93d-4312-9cda-ae5c22bdddb3" />
<img width="1215" height="795" alt="Captura de tela 2025-09-30 111210" src="https://github.com/user-attachments/assets/b6a74470-ed9d-434d-a4a4-e0ea0c053b74" />


