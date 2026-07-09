FROM php:8.5-fpm-alpine

ARG USERNAME=ci4
ARG GROUP=ci4

WORKDIR /var/www/html

RUN apk update && apk add --no-cache \
    icu-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    curl-dev \
    bash

RUN docker-php-ext-configure gd --with-freetype --with-jpeg

RUN docker-php-ext-install \
    intl \
    mysqli \
    pdo_mysql \
    mbstring \
    gd \
    zip \
    curl

COPY . .

RUN chmod -R 775 /var/www/html

RUN addgroup -g 1000 $GROUP && \
    adduser -u 1000 -G $GROUP -s /bin/sh -D $USERNAME

RUN chown -R $USERNAME:$GROUP /var/www/html

EXPOSE 9000

USER ${USERNAME}

CMD ["php-fpm"]
