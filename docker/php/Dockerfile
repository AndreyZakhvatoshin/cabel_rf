FROM php:8.3-fpm-alpine

WORKDIR /var/www/html

# Устанавливаем build-зависимости
RUN apk add --no-cache \
    $PHPIZE_DEPS \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    postgresql-dev \
    libzip-dev \
    icu-dev \
    oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        gd \
        pdo \
        pdo_pgsql \
        zip \
        intl \
        opcache \
    # Удаляем ТОЛЬКО build-зависимости
    && apk del --no-cache \
        $PHPIZE_DEPS \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        postgresql-dev \
        libzip-dev \
        icu-dev \
        oniguruma-dev

# Runtime-зависимости для расширений (имена пакетов для Alpine 3.22+)
RUN apk add --no-cache \
    libpng \
    libjpeg-turbo \
    freetype \
    postgresql-libs \
    libzip \
    icu

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Пользователь
ARG UID=1000
ARG GID=1000
RUN addgroup -g ${GID} -S appuser && \
    adduser -u ${UID} -G appuser -S -D -h /var/www/html appuser

RUN chown -R appuser:appuser /var/www/html

USER appuser

CMD ["php-fpm"]