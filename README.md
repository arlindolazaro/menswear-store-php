# Menswear Store

Aplicação PHP para apresentar publicações sobre vestuário masculino, receber mensagens de contacto e disponibilizar uma área administrativa para gerir conteúdos. A página Loja existente é uma apresentação estática; este repositório **não implementa carrinho, checkout, encomendas nem pagamentos**.

## Funcionalidades presentes

- Páginas públicas de apresentação, posts, contacto e uma página estática de produto.
- Listagem de posts e comentários persistidos em MySQL.
- Registo e início de sessão de utilizadores.
- Gestão administrativa de posts, categorias, utilizadores, comentários e mensagens.
- Acesso às páginas e ações de `Admin/` limitado a sessões autenticadas com o tipo `admin`.
- Palavras-passe novas guardadas com `password_hash()` e verificadas com `password_verify()`. Passwords em texto puro que já existam são convertidas para hash no próximo login válido.

## Tecnologias

- PHP 8.0 ou superior
- PDO e extensão `pdo_mysql`
- MySQL
- HTML, CSS, Bootstrap e JavaScript
- Font Awesome Free local, em [Admin/icons](Admin/icons)

## Requisitos

- PHP CLI e servidor PHP habilitado para PDO MySQL e Fileinfo.
- MySQL.

## Configuração da base de dados

1. Copie `.env.example` para `.env` e preencha as variáveis de conexão. Não versione `.env` nem use a senha de exemplo.
2. Crie o schema inicial:

```bash
mysql -u root -p < db/schema.sql
```

O SQL cria as tabelas usadas pelas consultas atuais: `usuarios`, `categorias`, `posts`, `comentarios` e `tabela_contacto`. O campo `usuarios.senha` tem espaço para hashes. Em bases existentes, preserve os dados e aumente a coluna para `VARCHAR(255)` se necessário; os passwords legados são migrados individualmente após autenticação bem-sucedida.

## Instalação e execução

A partir da raiz do projeto, com a base de dados disponível e o `.env` configurado:

```bash
php -S 127.0.0.1:8000
```

Abra `http://127.0.0.1:8000/`. O registo público cria apenas contas `user`. Para provisionar o primeiro administrador, registe uma conta e altere o respetivo campo `tipo` para `admin` diretamente na base de dados, usando uma sessão SQL local autorizada.

## Verificação de sintaxe

Para validar todos os scripts PHP no PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

## Estrutura

```text
menswear-store-php/
├── Admin/                 # Dashboard e gestão restrita a administradores
│   ├── categorias/
│   ├── comentario/
│   ├── data/
│   ├── icons/             # Font Awesome Free e licença
│   ├── mensagens/
│   ├── postagens/
│   ├── reparticoes/
│   └── users/
├── Config/                # Ligação PDO, autenticação e sessão
├── db/schema.sql          # Schema derivado das consultas do projeto
├── Images/                # Imagens das páginas públicas
├── Templates/             # Cabeçalho, rodapé e scripts
├── contacto.php
├── index.php
├── loja.php               # Apresentação estática; sem carrinho/checkout
├── posts.php
├── processa_formulario.php
├── login.php
├── logout.php
├── signup.php
└── sobre.php
```

## Capturas de ecrã

- Página inicial: _a adicionar_
- Página de posts: _a adicionar_
- Área de administração: _a adicionar_

## Licença e créditos

O repositório está sob a licença MIT; consulte [LICENSE](LICENSE). O pacote de ícones Font Awesome Free mantém os avisos e a licença dos autores em [Admin/icons/LICENSE.txt](Admin/icons/LICENSE.txt).

## Autor e repositório

- GitHub: [arlindolazaro](https://github.com/arlindolazaro)
- Código-fonte: [arlindolazaro/menswear-store-php](https://github.com/arlindolazaro/menswear-store-php)
