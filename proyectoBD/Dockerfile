# 1. Usamos una imagen oficial de PHP con Apache incluido
FROM php:8.2-apache

# 2. Instalamos las extensiones necesarias para conectarse a tu BD MariaDB/MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# 3. Copiamos todos tus archivos HTML, CSS y PHP dentro del servidor Apache
COPY . /var/www/html/

# 4. Habilitamos el módulo de reescritura de Apache por si acaso
RUN a2enmod rewrite

# 5. Exponemos el puerto estándar web
EXPOSE 80