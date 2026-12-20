# Development PHP image. The production multi-stage image (RoadRunner runtime)
# is introduced later in `add-deployment`; this one runs the console app, the
# test suites, and the RoadRunner HTTP worker for local serving.
FROM php:8.5-cli

# ext-intl: Symfony 8.2 logs a deprecation on every boot without it;
# ext-sockets: spiral/roadrunner-worker; ext-pcntl: the worker loop's signal
# handling; pcov: code coverage for mutation testing (disabled by default,
# enabled per-run via -d pcov.enabled=1).
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libpq-dev libicu-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql sockets pcntl intl \
    && pecl install pcov \
    && docker-php-ext-enable pcov \
    && echo "pcov.enabled=0" > /usr/local/etc/php/conf.d/pcov-default.ini \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# The RoadRunner server binary (the worker is our PHP script under public/).
COPY --from=ghcr.io/roadrunner-server/roadrunner:2024 /usr/bin/rr /usr/local/bin/rr

ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /app
