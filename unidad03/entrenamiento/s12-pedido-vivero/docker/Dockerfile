FROM docker.io/library/php:8.4-apache

# Configuración de desarrollo de PHP (display_errors = On, short_open_tag = Off…)
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

WORKDIR /var/www/html
