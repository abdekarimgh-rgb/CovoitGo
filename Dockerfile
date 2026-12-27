FROM php:8.5-apache

RUN docker-php-ext-install mysqli

WORKDIR /var/www/html/

COPY interface/ /var/www/html/
COPY config/ /var/www/config/

EXPOSE 80