# Stage 1: Base image with PHP and dependencies
FROM php:8.2-fpm-bookworm AS base

# Change the UID of the www-data user
RUN usermod -u 1000 www-data

# Install necessary dependencies
RUN apt update && apt install -y zlib1g-dev g++ git libicu-dev zip libzip-dev zip libpq-dev \
    && docker-php-ext-install intl opcache pdo mysqli pdo_mysql \
    && pecl install apcu \
    && docker-php-ext-enable apcu \
    && docker-php-ext-configure zip \
    && docker-php-ext-install zip 

# Install additional dependencies for GD and Imagick
RUN apt install -y libwebp-dev libjpeg62-turbo-dev libpng-dev libxpm-dev \
    libfreetype6-dev libmagickwand-dev
RUN pecl install imagick
RUN docker-php-ext-configure gd --with-freetype=/usr/include/ --with-jpeg=/usr/include/
RUN docker-php-ext-install gd
RUN docker-php-ext-enable imagick

# Set the working directory
WORKDIR /var/www

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install curl and bash
RUN apt-get update && apt-get install -y curl bash

# Install Ollama
#RUN curl -fsSL https://ollama.com/install.sh | sh

# Stage 2: Runtime image with Ollama service
#FROM base AS runtime

# Start Ollama service and pull the model
# CMD ollama serve & sleep 20 && ollama pull gemma2:9b && php-fpm