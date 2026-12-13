FROM docker.arvancloud.ir/php:8.1-bullseye

WORKDIR /app

RUN ln -snf /usr/share/zoneinfo/Asia/Tehran /etc/localtime && echo 'Asia/Tehran' > /etc/timezone

RUN apt-get update && apt-get upgrade && apt-get install -y \
    libfreetype-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd
RUN apt-get update && apt-get upgrade && apt-get install -y \
    libzip-dev \
    && docker-php-ext-install zip
RUN docker-php-ext-install pdo
RUN docker-php-ext-install pdo_mysql
RUN docker-php-ext-install opcache
RUN apt-get update && apt-get upgrade && apt-get install -y \
    libonig-dev \
    && docker-php-ext-install mbstring
RUN docker-php-ext-install bcmath

RUN set -ex \
    && pecl update-channels \
    && pecl install redis \
    && docker-php-ext-enable redis

RUN apt-get -y autoremove \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /tmp/pear/

COPY php.ini /etc/php/8.1/cli/conf.d/99-app.ini
#COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php \
    && php -r "unlink('composer-setup.php');" \
    && chmod +x composer.phar \
    && mv composer.phar /usr/local/bin/composer

RUN chmod +rwx /app

EXPOSE 8000

#ENTRYPOINT ["php", "artisan", "serve"]
#ENTRYPOINT ["composer", "install"]
