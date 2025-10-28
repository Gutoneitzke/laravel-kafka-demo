FROM php:8.2-fpm

# Instala dependências do sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    librdkafka-dev \
    && docker-php-ext-install pdo pdo_mysql zip

# Instala a extensão rdkafka via PECL
RUN pecl install rdkafka \
    && docker-php-ext-enable rdkafka

# Instala o Composer globalmente
RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer

# Define o diretório de trabalho
WORKDIR /var/www/html

# Expõe a porta do PHP
EXPOSE 8000