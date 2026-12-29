FROM php:8.3-apache-bookworm

ENV TZ=Asia/Jakarta
RUN echo "date.timezone = Asia/Jakarta" > /usr/local/etc/php/conf.d/timezone.ini

# Instal ekstensi PHP untuk MariaDB/MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Aktifkan mod_rewrite Apache
RUN a2enmod rewrite

# Salin seluruh kode backend
COPY . /var/www/html/

# Atur hak akses folder upload
RUN chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads

EXPOSE 80