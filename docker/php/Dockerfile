FROM php:7.4-apache

# Install ekstensi yg dibutuhkan CI3
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Apache Rewrite Module
RUN a2enmod rewrite

# Set docroot
ENV APACHE_DOCUMENT_ROOT=/var/www/html

WORKDIR /var/www/html
