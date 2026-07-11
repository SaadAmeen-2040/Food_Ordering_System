FROM php:8.2-apache

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache rewrite module
RUN a2enmod rewrite

# Fix Railway "More than one MPM loaded" error by explicitly disabling conflicting MPMs
RUN a2dismod mpm_event mpm_worker || true
RUN a2enmod mpm_prefork

# Diagnostics: Print enabled modules to the build log
RUN apache2ctl -M || true

# Copy project files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

WORKDIR /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]


