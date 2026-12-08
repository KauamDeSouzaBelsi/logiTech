# LogiTech — Sistema de Gerenciamento de Chamados

O **LogiTech** é um sistema de gerenciamento de chamados técnicos desenvolvido em PHP, com o objetivo de organizar e facilitar o acompanhamento de solicitações de suporte técnico.

O projeto utiliza uma estrutura baseada no padrão MVC (Model-View-Controller), separando as responsabilidades da aplicação e facilitando sua manutenção e evolução.

## Funcionalidades

- **Abertura de chamados:** cadastro de novos chamados com título, descrição e prioridade.
- **Listagem de chamados:** visualização dos chamados registrados no sistema.
- **Edição de chamados:** atualização das informações de chamados existentes.
- **Exclusão de chamados:** remoção de chamados que ainda podem ser excluídos.
- **Controle de prioridade:** classificação dos chamados em baixa, média e alta.
- **Controle de status:** acompanhamento dos chamados por meio dos estados aberto, em andamento e concluído.
- **Filtragem:** consulta de chamados de acordo com seu status.
- **Validação de dados:** verificação das informações antes de realizar operações no sistema.

## Tecnologias utilizadas

| Tecnologia | Aplicação |
|---|---|
| PHP 8.4+ | Lógica e desenvolvimento back-end |
| PostgreSQL | Gerenciamento do banco de dados |
| Composer | Gerenciamento de dependências e autoload |
| PDO | Comunicação com o banco de dados |
| PSR-4 | Autoloading e organização das classes |
| HTML | Estrutura das páginas |

## Arquitetura do projeto

O projeto segue uma organização inspirada no padrão MVC:

```text
logiTech/
│
├── app/
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── ChamadoController.php
│   │   └── tecnicoController.php
│   │
│   ├── Models/
│   │   ├── BaseModel.php
│   │   ├── Chamado.php
│   │   └── tecnico.php
│   │
│   └── Views/
│       └── chamados/
│           ├── criar.php
│           ├── editar.php
│           └── listar.php
│
├── config/
│   └── Database.php
│
├── public/
│   ├── index.php
│   └── router.php
│
├── composer.json
└── README.md
```

### Organização das pastas

- **Controllers:** recebem as requisições e controlam o fluxo da aplicação.
- **Models:** responsáveis pelas operações e consultas ao banco de dados.
- **Views:** apresentam as informações e formulários ao usuário.
- **Config:** concentra as configurações de conexão com o banco de dados.
- **Public:** contém o ponto de entrada e o roteador da aplicação.

## Banco de dados

O sistema utiliza PostgreSQL para armazenar as informações.

Entre as estruturas utilizadas estão:

- `chamados`: armazena os chamados técnicos, incluindo título, descrição, prioridade, status e data de criação.
- `tecnicos`: armazena informações dos técnicos, como nome, especialidade e situação de atividade.

O relacionamento entre chamados e técnicos permite associar um técnico responsável a um chamado.

## Instalação e execução

### 1. Pré-requisitos

Antes de iniciar, é necessário ter instalado:

- PHP 8.4 ou superior.
- PostgreSQL.
- Composer.

### 2. Clone o repositório

```bash
git clone https://github.com/KauamDeSouzaBelsi/logiTech.git
```

### 3. Entre na pasta do projeto

```bash
cd logiTech
```

### 4. Instale as dependências

```bash
composer install
```

Caso necessário, gere novamente o autoload:

```bash
composer dump-autoload
```

### 5. Configure o banco de dados

Crie o banco de dados PostgreSQL e configure os dados de conexão no arquivo:

```text
config/Database.php
```

Configure o endereço do servidor, nome do banco, usuário e senha conforme seu ambiente.

> Não publique senhas ou credenciais reais no repositório. O ideal é utilizar variáveis de ambiente para essas configurações.

Também é necessário criar as tabelas e os tipos utilizados pela aplicação.

### 6. Execute o projeto

Na pasta raiz, execute:

```bash
php -S localhost:8000 -t public public/router.php
```

Depois, acesse:

```text
http://localhost:8000
```

## Objetivo do projeto

O LogiTech foi desenvolvido como uma aplicação prática para trabalhar conceitos de desenvolvimento back-end, organização de código, integração com banco de dados e implementação de operações CRUD.

O projeto também permite aprofundar conhecimentos em PHP, orientação a objetos, arquitetura MVC, consultas SQL e validação de informações.

## Autor

**Kauam de Souza Belsi**

Estudante de Desenvolvimento de Sistemas, interessado em programação back-end, banco de dados e engenharia de software.

[GitHub](https://github.com/KauamDeSouzaBelsi)
