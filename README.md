# Website Imobiliário - Shâmia Mendes

Este é um projeto de website imobiliário completo e responsivo desenvolvido com Laravel 11, PHP 8.1+, Bootstrap 5 e MySQL. O sistema inclui uma página pública no formato *one-page* e um painel administrativo para gerenciamento de conteúdo.

## Funcionalidades

### Lado Público
- **Página Principal (One-Page):** Apresenta todas as seções principais do site.
- **Imóveis em Destaque:** Carrossel com imóveis selecionados.
- **Listagem de Imóveis:** Páginas de listagem geral e por país (Brasil, Portugal, Flórida).
- **Detalhes do Imóvel:** Página dedicada com galeria de fotos, descrição, detalhes, mapa de localização (Leaflet/OpenStreetMap) e imóveis relacionados.
- **Financiamento EUA:** Seção e página dedicada com formulário para simulação de financiamento.
- **Curiosidades:** Seção com posts e artigos.
- **Contato:** Formulário de contato com envio de e-mail para o administrador.
- **Design Responsivo:** Adaptado para desktops, tablets e celulares.

### Painel Administrativo
- **Autenticação:** Login seguro para administradores.
- **Dashboard:** Visão geral com estatísticas e atividades recentes.
- **CRUD de Imóveis:** Gerenciamento completo de imóveis, incluindo upload de múltiplas imagens.
- **CRUDs Adicionais:** Gerenciamento de parceiros, vídeos de redes sociais e curiosidades.
- **Gerenciamento de Financiamento:** Visualize e responda às solicitações de financiamento.
- **Configurações do Site:** Altere cores, logo, textos, número de WhatsApp e links de redes sociais dinamicamente.

## Requisitos do Servidor

- PHP >= 8.1
- Composer 2.x
- Node.js >= 18.x
- MySQL >= 8.0
- Extensões PHP: BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PCRE, PDO, Tokenizer, XML, Zip

## Guia de Instalação (Ambiente de Desenvolvimento)

Siga os passos abaixo para configurar o projeto em seu ambiente local.

### 1. Clonar o Repositório

Primeiro, clone o projeto para sua máquina local (ou descompacte o arquivo `shamia-imobiliaria.zip`).

```bash
git clone <URL_DO_REPOSITORIO> shamia-imobiliaria
cd shamia-imobiliaria
```

### 2. Instalar Dependências

Instale as dependências do PHP com o Composer e do JavaScript com o NPM.

```bash
# Instalar dependências do PHP
composer install

# Instalar dependências do Node.js
npm install

# Compilar os assets (CSS/JS)
npm run build
```

### 3. Configurar o Ambiente

Copie o arquivo de exemplo `.env.example` para criar seu próprio arquivo de configuração `.env`.

```bash
cp .env.example .env
```

Em seguida, gere a chave da aplicação Laravel.

```bash
php artisan key:generate
```

### 4. Configurar o Banco de Dados

Abra o arquivo `.env` em um editor de texto e atualize as variáveis de conexão com o banco de dados de acordo com sua configuração local:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shamia_imobiliaria
DB_USERNAME=root
DB_PASSWORD=
```

**Observação:** Crie um banco de dados chamado `shamia_imobiliaria` (ou o nome que você definiu em `DB_DATABASE`) no seu servidor MySQL.

### 5. Executar as Migrations e Seeders

As *migrations* criarão a estrutura de tabelas no banco de dados, e os *seeders* irão popular o banco com dados iniciais (usuário admin, países, configurações, etc.).

```bash
php artisan migrate --seed
```

### 6. Criar o Link Simbólico de Armazenamento

Para que as imagens carregadas (imóveis, parceiros, etc.) fiquem acessíveis publicamente, crie o link simbólico.

```bash
php artisan storage:link
```

### 7. Iniciar o Servidor de Desenvolvimento

Com tudo configurado, inicie o servidor de desenvolvimento do Laravel.

```bash
php artisan serve
```

O site estará acessível em `http://127.0.0.1:8000`.

## Acesso ao Painel Administrativo

- **URL:** `http://127.0.0.1:8000/admin`
- **E-mail:** `admin@shamiamendes.com`
- **Senha:** `admin123`

**É altamente recomendável que você altere a senha do administrador após o primeiro login.**

## Guia para Deploy em Produção

Para fazer o deploy em um servidor de produção, siga os passos de instalação acima, mas com as seguintes considerações:

1.  **Configuração do `.env`:**
    - Defina `APP_ENV=production`.
    - Defina `APP_DEBUG=false`.
    - Configure as variáveis `DB_*` com as credenciais do banco de dados de produção.
    - Configure as variáveis de e-mail (`MAIL_*`) para um serviço de envio de e-mail transacional (ex: Amazon SES, SendGrid) para garantir a entrega dos e-mails de contato e financiamento.

2.  **Otimizações:**
    Execute os seguintes comandos para otimizar a aplicação para produção:

    ```bash
    composer install --optimize-autoloader --no-dev
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```

3.  **Servidor Web:**
    Configure seu servidor web (Nginx ou Apache) para apontar a raiz do documento para o diretório `public` do projeto. Certifique-se de que as permissões de arquivo para os diretórios `storage` e `bootstrap/cache` estejam configuradas corretamente.
