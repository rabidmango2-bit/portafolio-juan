# Imagen para publicar el proyecto en Render (o cualquier servicio con Docker).
# PHP 8.3 con Apache: es el mismo tipo de servidor que usa Laragon.
FROM php:8.3-apache

# Extensión para conectarse a MySQL con PDO, y configuración de producción
# (php.ini-production oculta los errores en pantalla; van al log)
RUN docker-php-ext-install pdo_mysql \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && a2enmod rewrite headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
    && echo 'ServerTokens Prod' >> /etc/apache2/conf-available/security.conf \
    && echo 'ServerSignature Off' >> /etc/apache2/conf-available/security.conf \
    && echo 'expose_php = Off' > "$PHP_INI_DIR/conf.d/zz-produccion.ini"

# Copia el código (lo que no se copia está en .dockerignore)
COPY --chown=www-data:www-data . /var/www/html/

# Render indica el puerto en la variable PORT (10000 por defecto);
# al iniciar, Apache se configura para escuchar en ese puerto.
ENV PORT=10000
EXPOSE 10000
CMD ["sh", "-c", "sed -i \"s/Listen 80$/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
