FROM dunglas/frankenphp:1-php8.6

RUN set -eux; \
    install-php-extensions \
    gd \
    mbstring \
    pdo_mysql \
    ;
