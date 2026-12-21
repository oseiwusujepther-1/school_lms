FROM php:8.1-apache

RUN docker-php-ext-install pdo_mysql mysqli

RUN a2enmod rewrite headers

COPY apache/production.conf /etc/apache2/sites-available/000-default.conf
COPY . /var/www/html/

RUN mkdir -p /var/www/html/assets/uploads/photos /var/www/html/assets/uploads/logos \
    && chown -R www-data:www-data /var/www/html/assets/uploads \
    && chmod -R 0750 /var/www/html/assets/uploads

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
  CMD php -r 'exit(@file_get_contents("http://127.0.0.1/health.php") === false ? 1 : 0);'
