# Sistema de Gestão de Estoque

Sistema completo de gestão de estoque desenvolvido com **Laravel 11**, **Livewire**, **MySQL** e **Bootstrap 5**.

## Funcionalidades

- **Login/Logout** com validação de credenciais
- **Nome do usuário logado** exibido na barra de navegação
- **Cadastro de Produtos (CRUD)** — Adicionar, Editar, Excluir
- **Busca de produtos** por nome
- **Listagem automática** dos produtos
- **Gestão de Estoque** — Entrada e Saída de produtos
- **Alerta de estoque mínimo** quando quantidade fica abaixo do limite
- **Registro de data** das movimentações

## Requisitos

- PHP 8.2+
- Composer
- MySQL 8.0 (ou SQLite para desenvolvimento)
- Node.js (opcional, para compilação de assets)

## Instalação

```bash
# Clonar o repositório
git clone https://github.com/gabao0011/Estoque.git
cd Estoque

# Instalar dependências PHP
composer install

# Copiar arquivo de configuração
cp .env.example .env

# Gerar chave da aplicação
php artisan key:generate

# Configurar banco de dados no .env
# Para MySQL:
# DB_CONNECTION=mysql
# DB_DATABASE=simulado_senai
# DB_USERNAME=root
# DB_PASSWORD=

# Executar migrations
php artisan migrate

# Popular banco com dados iniciais
php artisan db:seed

# Iniciar servidor
php artisan serve
```

## Acesso

Após executar o seed, os seguintes usuários estarão disponíveis:

| Nome    | Email              | Senha |
|---------|--------------------|-------|
| Gabriel | gabriel@email.com  | 123   |
| Joao    | joao@email.com     | 123   |
| Maria   | maria@email.com    | 123   |

## Estrutura do Banco de Dados

### Tabela `users` (Usuários)
| Campo    | Tipo         |
|----------|-------------|
| id       | INT (PK)    |
| name     | VARCHAR(100)|
| email    | VARCHAR(100)|
| password | VARCHAR(100)|

### Tabela `produtos`
| Campo          | Tipo           |
|----------------|----------------|
| id_produto     | INT (PK)       |
| nome           | VARCHAR(100)   |
| descricao      | VARCHAR(255)   |
| preco          | DECIMAL(10,2)  |
| quantidade     | INT            |
| estoque_minimo | INT            |

### Tabela `movimentacoes`
| Campo            | Tipo         |
|------------------|-------------|
| id_movimentacao  | INT (PK)    |
| tipo             | VARCHAR(10) |
| quantidade       | INT         |
| data             | DATE        |
| id_produto       | INT (FK)    |

## Tecnologias

- **Backend:** PHP 8 / Laravel 11
- **Frontend:** Bootstrap 5 + Livewire
- **Banco de Dados:** MySQL 8.0
- **Ícones:** Bootstrap Icons

## Script SQL (MySQL)

```sql
CREATE DATABASE simulado_senai;
USE simulado_senai;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100)
);

CREATE TABLE produtos (
    id_produto INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    descricao VARCHAR(255),
    preco DECIMAL(10,2),
    quantidade INT,
    estoque_minimo INT
);

CREATE TABLE movimentacoes (
    id_movimentacao INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(10),
    quantidade INT,
    data DATE,
    id_produto INT,
    FOREIGN KEY (id_produto) REFERENCES produtos(id_produto)
);
```
