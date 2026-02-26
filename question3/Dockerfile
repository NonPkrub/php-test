FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

COPY php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html

COPY . /var/www/html