FROM php:7.4-apache

RUN apt-get update && apt-get install -y \
    libcurl4-openssl-dev \
    pkg-config \
    libonig-dev \
    libzip-dev \
    default-mysql-client \
    && docker-php-ext-install curl mbstring pdo_mysql zip

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html
