# Portal Jurídico

Projeto desenvolvido utilizando Symfony, Twig, Bootstrap, Stimulus e MySQL.

## Requisitos

- Git
- Docker
- Docker Compose

## Instalação e execução

**1. Clonar o repositório**

```bash
git clone https://github.com/lucasmarques2020/portal-juridico
cd portal-juridico
```

**2. Configurar as variáveis de ambiente**

```bash
cp .env.example .env
```

**3. Subir os containers**

```bash
docker compose up -d --build
```

**4. Configurar o ambiente da aplicação**

```bash
docker compose exec app cp .env.local.example .env.local
```

**5. Instalar as dependências**

```bash
docker compose exec app composer install
```

**6. Instalar os assets**

```bash
docker compose exec app php bin/console importmap:install
```

Os comandos de instalação também podem ser executados diretamente no terminal do container `app` pelo VSCode, sem o prefixo `docker compose exec app`.

## Acessar a aplicação

Após a instalação, acessar:

- [Consulta de processos](http://localhost:8080/processos)
- [Favoritos](http://localhost:8080/favoritos)

## Encerrar a aplicação

```bash
docker compose down
```

## Tecnologias utilizadas

- PHP 8.2
- Symfony 7.4
- Twig
- Bootstrap 5
- Bootstrap Icons
- Stimulus
- MySQL 8.4
- Docker

(Gerei no https://readme.so/editor)