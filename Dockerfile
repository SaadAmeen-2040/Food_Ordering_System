FROM php:8.2-apache

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Fix Railway "More than one MPM loaded" error
# The php:8.2-apache base image loads mpm_event by default.
# We must disable conflicting MPMs and ensure only mpm_prefork is loaded.
RUN a2dismod mpm_event mpm_worker || true && \
    a2enmod mpm_prefork

# Enable Apache rewrite module
RUN a2enmod rewrite

# Copy project files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

WORKDIR /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]

