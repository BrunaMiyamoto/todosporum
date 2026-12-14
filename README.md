# Todos Por Um — Plataforma Web

> Plataforma para cidadãos de Marília (SP) compartilharem ideias, dúvidas e reclamações e acompanharem projetos de lei, aproximando a população das decisões da cidade.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white)
![Firebase](https://img.shields.io/badge/Firebase_Auth-FFCA28?logo=firebase&logoColor=black)

🏆 Semifinalista do **Empreenda Senac 2026** (categoria Cursos Técnicos) · Ideia validada com **95 participantes**

## 📌 Sobre o projeto

O "Todos Por Um" nasceu com a missão de criar uma ponte de conexão e suporte, buscando facilitar o acesso a informações importantes, ao exercicio da cidadania e o fortalecimento de redes de colaboração. Acreditamos que a tecnologia deve ser um meio para humanizar processos e aproximar pessoas, e este projeto é a materialização dessa ideia.

Este repositório contém a **aplicação web e a API**. O [aplicativo mobile em Flutter](https://github.com/BrunaMiyamoto/app_todosporum) usa o mesmo backend e a mesma autenticação: a conta criada em um funciona no outro.

## Status do Desenvolvimento
O projeto está em **desenvolvimento ativo**. Novas funcionalidades e refatorações são implementadas conforme a progressão do nosso aprendizado acadêmico.

## 🌐 Demonstração

👉 [todosporum.infinityfreeapp.com](https://todosporum.infinityfreeapp.com/?i=1)

> ⚠️ Versão de demonstração em hospedagem gratuita. Pode estar fora do ar e **não inclui as implementações mais recentes**.

## ✨ Funcionalidades

- Autenticação com Firebase (Google e telefone com SMS), integrada ao Laravel por validação de token
- Cadastro e perfil de usuário, com edição de dados
- Fórum de postagens (ideias, dúvidas e reclamações)
- Curtidas e comentários nas postagens
- API compartilhada com o app mobile (`/api/firebase-login`)

## 🛠️ Tecnologias

| Camada | Tecnologia |
|---|---|
| Back-end | PHP 8.4, Laravel |
| Front-end | Blade, JavaScript, Tailwind CSS |
| Banco de dados | MySQL |
| Autenticação | Firebase Authentication |
| Versionamento | Git e GitHub |

## 🏗️ Como a autenticação funciona

1. O usuário entra pelo Firebase (web ou app).
2. O cliente envia o token para `POST /api/firebase-login`.
3. O Laravel valida o token, cria ou recupera o usuário e abre a sessão.

## 🚀 Como executar

### Pré-requisitos
- PHP >= 8.4.1
- Composer
- Node.js e npm
- MySQL
- Projeto no Firebase com Authentication ativado

### Instalação

```bash
git clone https://github.com/BrunaMiyamoto/todosporum.git
cd todosporum
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure o banco e as credenciais do Firebase no `.env`, depois:

```bash
php artisan migrate
npm run dev
php artisan serve
```

Acesse: http://localhost:8000

## 🔐 Variáveis de ambiente

Nenhuma chave real é versionada. Use o `.env.example` como base e preencha com as suas credenciais.

## 🗺️ Próximos passos

- [ ] Testes automatizados
- [ ] Votação de projetos de lei
- [ ] Atualizar a versão hospedada

## 🎓 Contexto

Projeto de conclusão do curso Técnico em Informática para Internet — Senac Marília (2026).

## 🤖 Uso de IA

Parte do desenvolvimento contou com o apoio de ferramentas de IA para tirar dúvidas, depurar e revisar código. As decisões de arquitetura, a integração e os testes foram feitos por mim.
