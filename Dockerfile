# Le Bon Poste on Coolify: Laravel 13 on PHP 8.4 (serversideup image: nginx + PHP-FPM on port 8080), with Node for
# Inertia SSR and Chromium for the resume PDFs. The same image runs web, queue, scheduler and ssr
# (docker-compose.coolify.yml).
FROM serversideup/php:8.4-cli-bookworm AS vendor
WORKDIR /var/www/html
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader
COPY --chown=www-data:www-data . .
RUN composer dump-autoload --no-dev --optimize

FROM node:24-bookworm-slim AS assets
WORKDIR /app
# Chromium comes from Debian in the final image.
ENV PUPPETEER_SKIP_DOWNLOAD=1
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
# Vite resolves Ziggy from vendor/.
COPY --from=vendor /var/www/html/vendor ./vendor
RUN npm run build

FROM serversideup/php:8.4-fpm-nginx-bookworm
USER root
RUN install-php-extensions intl \
    && apt-get update \
    && apt-get install -y --no-install-recommends chromium \
    && rm -rf /var/lib/apt/lists/*
# Node and npm for SSR and Browsershot (which asks npm where global modules live).
COPY --from=node:24-bookworm-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:24-bookworm-slim /usr/local/lib/node_modules/npm /usr/local/lib/node_modules/npm
RUN ln -s ../lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm

USER www-data
WORKDIR /var/www/html
COPY --from=vendor --chown=www-data:www-data /var/www/html ./
COPY --from=assets --chown=www-data:www-data /app/node_modules ./node_modules
COPY --from=assets --chown=www-data:www-data /app/public/build ./public/build
COPY --from=assets --chown=www-data:www-data /app/bootstrap/ssr ./bootstrap/ssr

ENV CV_CHROME_PATH=/usr/bin/chromium \
    CV_CHROME_NO_SANDBOX=true \
    CV_NODE_BINARY=/usr/local/bin/node \
    CV_NPM_BINARY=/usr/local/bin/npm \
    PHP_OPCACHE_ENABLE=1 \
    PHP_MEMORY_LIMIT=256M \
    PHP_MAX_EXECUTION_TIME=60 \
    PHP_UPLOAD_MAX_FILE_SIZE=10M \
    PHP_POST_MAX_SIZE=32M \
    PHP_FPM_PM_CONTROL=ondemand \
    PHP_FPM_PM_MAX_CHILDREN=4 \
    HEALTHCHECK_PATH=/up
