FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql

# 👇 ESTA LÍNEA CORRIGE EL AVISO AH00558 Y QUITA EL RETRASO DE DNS
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

COPY . /var/www/html/
RUN a2enmod rewrite
EXPOSE 80
