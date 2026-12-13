FROM docker.arvancloud.ir/openswoole/swoole:php8.2

WORKDIR /app

RUN apt-get update  \
    && apt-get install -y build-essential supervisor openssl libzip-dev gcc g++ make vim unzip curl git \
    # gd
    && docker-php-ext-configure gd \
	&& docker-php-ext-install gd \
    # mysql
	&& docker-php-ext-install mysqli pdo pdo_mysql mbstring \
	# opcache
	&& docker-php-ext-enable opcache \
	# exif
    && docker-php-ext-install exif \
    && docker-php-ext-install sockets \
    && docker-php-ext-install pcntl \
    && docker-php-ext-install bcmath \
	# zip
	&& docker-php-ext-install zip \
    # soap
    && docker-php-ext-install soap \
	&& apt-get autoclean -y \
	&& rm -rf /var/lib/apt/lists/* \
	&& rm -rf /tmp/pear/

RUN set -ex \
    && pecl update-channels \
    && pecl install redis-stable \
    && docker-php-ext-enable redis

COPY php.ini /usr/local/etc/php/conf.d/99-app.ini
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY start-container /usr/local/bin/start-container

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php \
    && php -r "unlink('composer-setup.php');" \
    && chmod +x composer.phar \
    && mv composer.phar /usr/local/bin/composer

RUN chmod +rwx /app

EXPOSE 80

CMD [ "start-container" ]
