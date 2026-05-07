FROM php:7.4-apache


RUN docker-php-ext-install mysqli

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html/system/storage \
    && chmod -R 755 /var/www/html/system/storage
    
EXPOSE 80 