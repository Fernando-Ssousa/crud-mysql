# 👤 CRUD MySQL — Cadastro de Usuários

**Última atualização:** 04 de abril de 2025

<!--
<div style="display: flex; justify-content: center; align-items: center;">
  <img src="./images/urna.gif" alt="Demonstração do projeto Urna Eletrônica" width="800" />
</div>
-->

## 📌 Sobre o projeto

O **crud-mysql** é uma aplicação web simples de cadastro de usuários, na qual é possível **cadastrar**, **listar**, **buscar**, **editar** e **excluir** registros, ou seja, as quatro operações de um **CRUD** (*Create, Read, Update, Delete*).

Ele foi desenvolvido como um **trabalho de faculdade em conjunto das matérias de PHP e Banco de Dados**, com o objetivo de aprimorar os conhecimentos em CRUD. Foi também o meu **primeiro projeto com um banco de dados relacional**: o **MySQL**, executado pelo **XAMPP**.

Responsável por criar uma instancia de conexão com tabelas do banco de dados - Professor **Sérgio Luiz Tonsig**

A aplicação possui as seguintes funcionalidades:

- **Cadastro de usuários:** tela inicial com formulário de CPF, nome, celular, e-mail, login e senha. A senha é salva como **hash**, usando `password_hash`.
- **Lista de usuários:** tabela com ID, nome e e-mail de todos os cadastrados, com as ações **Editar** e **Excluir**.
- **Busca:** pesquisa por **CPF**, **nome** ou **e-mail**, inclusive com parte do valor (`LIKE`).
- **Edição:** alteração de nome, celular, e-mail e login.
- **Exclusão:** remoção de um usuário, com pedido de confirmação antes.

### 🔄 Como funciona

Os formulários em HTML enviam os dados para os arquivos **PHP**, que usam a classe `Db` para se conectar ao MySQL via **PDO** e montar os comandos SQL:

| Operação | Arquivo | Comando SQL |
|---|---|---|
| Cadastrar | `php/cadastro.php` | `INSERT` |
| Listar | `php/listaUsers.php` | `SELECT` |
| Buscar | `php/buscaUser.php` | `SELECT ... LIKE` |
| Editar | `php/atualizaUser.php` | `SELECT` e `UPDATE` |
| Excluir | `php/excluirUser.php` | `DELETE` |

### 🗂️ Estrutura do projeto

```
crud-mysql/
├── index.php              # Página inicial (formulário de cadastro)
├── classes/
│   ├── Db.class.php       # Conexão com o banco e montagem dos comandos SQL
│   └── Usuario.php        # Classe que representa o usuário
├── html/
│   ├── form.html          # Formulário de cadastro
│   └── buscarUsuario.html # Formulário de busca
├── php/
│   ├── cadastro.php       # Cadastra um usuário
│   ├── listaUsers.php     # Lista os usuários
│   ├── buscaUser.php      # Busca usuários
│   ├── atualizaUser.php   # Edita um usuário
│   └── excluirUser.php    # Exclui um usuário
├── css/
│   ├── style.css          # Estilo do cadastro, edição e exclusão
│   ├── lista.css          # Estilo da listagem
│   └── buscaUser.css      # Estilo da busca
└── LICENSE
```

## 🛠️ Tecnologias utilizadas

- HTML5
- CSS3
- PHP (orientação a objetos e PDO)
- MySQL
- XAMPP (Apache e MySQL)

## 📚 O que aprendi

- **Banco de dados relacional:** criação de banco e tabela no MySQL, com chave primária.
- **CRUD com SQL:** uso de `INSERT`, `SELECT`, `UPDATE` e `DELETE`.
- **Conexão entre PHP e MySQL:** uso de **PDO** e tratamento de exceções.
- **Orientação a objetos:** organização do código em classes.
- **Formulários:** envio de dados com `POST` e `GET` e leitura com `$_POST` e `$_GET`.
- **Segurança de senhas:** armazenamento com `password_hash`, em vez de texto puro.
- **Ambiente de desenvolvimento local:** uso do XAMPP, do Apache e do phpMyAdmin.

## 🚀 Como executar o projeto

### ✅ Pré-requisitos

- [XAMPP](https://www.apachefriends.org/pt_br/index.html) instalado (inclui Apache, PHP e MySQL/MariaDB).
- Um navegador atualizado.

### 📥 Passo a passo

**1. Baixe o projeto**

```bash
git clone https://github.com/Fernando-Ssousa/crud-mysql.git
```

Ou clique em **Code → Download ZIP** no GitHub e extraia o arquivo.

**2. Copie a pasta para o `htdocs` do XAMPP**

| Sistema | Caminho padrão |
|---|---|
| Windows | `C:\xampp\htdocs\crud-mysql` |
| Linux | `/opt/lampp/htdocs/crud-mysql` |
| macOS | `/Applications/XAMPP/htdocs/crud-mysql` |

**3. Inicie o Apache e o MySQL**

Abra o **XAMPP Control Panel** e clique em **Start** ao lado de **Apache** e de **MySQL**.

**4. Crie o banco de dados**

Acesse `http://localhost/phpmyadmin`, abra a aba **SQL** e execute:

```sql
CREATE DATABASE IF NOT EXISTS unisale
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE unisale;

CREATE TABLE IF NOT EXISTS usuarios (
    idusuarios INT AUTO_INCREMENT PRIMARY KEY,
    cpf        VARCHAR(14)  NOT NULL UNIQUE,
    nome       VARCHAR(100) NOT NULL,
    celular    VARCHAR(20)  NOT NULL,
    email      VARCHAR(100) NOT NULL,
    login      VARCHAR(50)  NOT NULL,
    senha      VARCHAR(255) NOT NULL
);
```

**5. Confira a conexão**

A classe `classes/Db.class.php` usa os valores padrão do XAMPP. Se o seu MySQL for diferente, altere-os no construtor:

| Configuração | Valor padrão |
|---|---|
| Host | `127.0.0.1` |
| Porta | `3306` |
| Usuário | `root` |
| Senha | (vazia) |
| Banco | `unisale` |

**6. Acesse o projeto**

```
http://localhost/crud-mysql/
```

### ⚠️ Possíveis problemas

- **A página mostra o código PHP ou baixa o arquivo:** acesse por `http://localhost/crud-mysql/`, e não abrindo o arquivo diretamente.
- **Erro `Call to a member function beginTransaction() on null`:** a conexão com o banco falhou. Verifique se o MySQL está iniciado, se o banco `unisale` existe e se os dados do passo 5 estão corretos. Os detalhes ficam em `php/erro.log`.
- **Aparece "cadastrado com sucesso", mas o usuário não está na lista:** o comando SQL falhou. As causas comuns são CPF repetido ou um apóstrofo em algum campo (ex.: `D'Ávila`).
- **O MySQL não inicia:** a porta `3306` pode estar em uso por outra instalação do MySQL.

## ⚠️ Observações

Este é um projeto de **estudo** e **não deve ser usado em produção** da forma atual:

- Os comandos SQL são montados juntando textos, o que permite **SQL Injection**. A melhoria indicada é usar *prepared statements*.
- As telas de busca e edição exibem os dados sem `htmlspecialchars`, o que abre brecha para **XSS**.
- Não há tela de login: qualquer pessoa com acesso à aplicação pode ver, editar e excluir usuários.
- As mensagens de sucesso aparecem mesmo quando a operação falha.
- A exclusão é feita por um link (`GET`), sem proteção contra requisições forjadas.

## 📄 Licença

Este projeto está licenciado sob a licença MIT. Consulte o arquivo [LICENSE](./LICENSE) para mais detalhes.
