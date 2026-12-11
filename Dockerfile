FROM php:8.2-apache

# Instalar extensiones necesarias para Yii2 y MySQL
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev zip unzip git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql gd

# Apuntar Apache a la carpeta /web de Yii2
ENV APACHE_DOCUMENT_ROOT /var/www/html/web
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Copiar todo el proyecto al servidor
COPY . /var/www/html/

# Dar permisos de escritura a Yii2 y a la carpeta de evidencias
RUN mkdir -p /var/www/html/web/assets /var/www/html/runtime /var/www/html/web/uploads \
    && chown -R www-data:www-data /var/www/html/web/assets /var/www/html/runtime /var/www/html/web/uploads \
    && chmod -R 775 /var/www/html/web/assets /var/www/html/runtime /var/www/html/web/uploads

EXPOSE 80
