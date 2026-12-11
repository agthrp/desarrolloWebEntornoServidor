FROM docker.io/library/php:8.4-apache

# Configuración de desarrollo de PHP (display_errors = On, short_open_tag = Off…)
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# La raíz del servidor es la carpeta public/ de la aplicación: el resto del código
# (clases, configuración…) no se puede pedir desde el navegador
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html
