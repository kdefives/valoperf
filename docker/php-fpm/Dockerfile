ARG PHP_VERSION=7.4-fpm

# base image
FROM php:${PHP_VERSION} as base

WORKDIR /var/www

COPY docker/php-fpm/wait-for-it.sh /usr/bin/wait-for-it
RUN chmod +x /usr/bin/wait-for-it

RUN apt-get update \
    && apt-get install -y ssh zip unzip libpq-dev git \
    && docker-php-ext-install pdo mysqli pdo_mysql

RUN mkdir /root/.composer/

RUN curl https://getcomposer.org/composer-stable.phar -o /usr/bin/composer && chmod +x /usr/bin/composer

RUN curl https://get.symfony.com/cli/installer | bash && mv /root/.symfony/bin/symfony /usr/local/bin/symfony

COPY app/ /var/www

# php-fpm image
FROM base as php-fpm

EXPOSE 9000

CMD composer install; wait-for-it database-valoperf:3306 -- php bin/console doctrine:migrations:migrate --no-interaction ;  php-fpm
