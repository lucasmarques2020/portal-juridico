FROM php:8.2-apache

# Instalação das dependências
RUN apt-get update && apt-get install -y \
    git \
    acl \
    unzip \
    libicu-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

# Instalação das extensões
RUN docker-php-ext-install \
    pdo_mysql \
    intl \
    zip

# Instalação do Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configuração do Apache
COPY apache.conf /etc/apache2/sites-available/000-default.conf

# Setando o diretório de trabalho
WORKDIR /var/www/html