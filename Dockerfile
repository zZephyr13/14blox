# Use the official PHP image with Apache pre-installed
FROM php:8.3-apache

# Install system dependencies and PHP extensions (like PDO MySQL)
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -y pdo pdo_mysql gd

# Enable Apache mod_rewrite (commonly required for PHP frameworks like Laravel)
RUN a2enmod rewrite

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy application source code to the Apache document root
COPY . /var/www/html/

# Set correct permissions for web servers
RUN chown -r www-data:www-data /var/www/html

# Expose port 80 to the host network
EXPOSE 10000
