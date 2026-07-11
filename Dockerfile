FROM php:8.2-apache

# Disable conflicting MPMs and enable prefork (must run first to avoid conflict)
RUN (a2dismod mpm_event mpm_worker || true) && a2enmod mpm_prefork

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Fix "More than one MPM loaded" error by explicitly removing conflicting MPM modules
# The php:8.2-apache image may have mpm_event and mpm_worker symlinks in mods-enabled
RUN rm -f /etc/apache2/mods-enabled/mpm_event.load && \
    rm -f /etc/apache2/mods-enabled/mpm_worker.load && \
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

