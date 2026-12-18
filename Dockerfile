FROM php:8.3-apache

RUN apt-get update \
	&& apt-get install -y --no-install-recommends libzip-dev unzip \
	&& docker-php-ext-install mysqli zip \
	&& a2enmod rewrite \
	&& rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY composer.json composer.lock ./
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

COPY . .
RUN chown -R www-data:www-data /var/www/html

EXPOSE 8080
CMD ["sh", "-c", "port=\"${PORT:-8080}\"; sed -i \"s/Listen 80/Listen $port/\" /etc/apache2/ports.conf; sed -i \"s/:80>/:$port>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]