FROM dunglas/frankenphp:1.13.1-php8.3-alpine

LABEL org.opencontainers.image.title="uts-pl-backend"

RUN install-php-extensions pdo_mysql pcntl bcmath zip opcache intl

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Pengguna non-root dengan UID tetap
RUN adduser -D -u 10001 appuser

WORKDIR /app

COPY --chown=appuser:appuser composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY --chown=appuser:appuser . .
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R appuser:appuser storage bootstrap/cache /data/caddy /config/caddy \
    && chmod -R 775 storage bootstrap/cache \
    && (setcap -r /usr/local/bin/frankenphp || true)

COPY Caddyfile /etc/frankenphp/Caddyfile
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh && chmod +x /usr/local/bin/docker-entrypoint.sh

USER appuser

EXPOSE 8000

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]