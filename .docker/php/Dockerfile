# Etapa base para desenvolvimento
FROM php:8.4-fpm-alpine AS base

# Instalar dependências do sistema e extensões do PHP
RUN apk add --no-cache \
    postgresql-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    oniguruma-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    linux-headers \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath gd zip

# Instalar o Redis (PECL)
RUN apk add --no-cache --virtual .build-deps pcre-dev ${PHPIZE_DEPS} \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar diretório de trabalho
WORKDIR /var/www/backend

# Configurar permissões para o usuário www-data (para evitar problemas de permissão em CI/CD e ambientes locais)
RUN chown -R www-data:www-data /var/www/backend

USER www-data

# Etapa de Produção (Exemplo de Multi-stage build para CI/CD futuro)
FROM base AS production
COPY . /var/www/backend
RUN composer install --no-dev --optimize-autoloader
# (Adicionar comandos para cache de rotas e configurações aqui)
