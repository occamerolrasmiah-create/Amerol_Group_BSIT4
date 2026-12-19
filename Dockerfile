FROM wordpress:php8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates \
    && update-ca-certificates \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/

COPY wp-config-render.php /var/www/html/wp-config.php