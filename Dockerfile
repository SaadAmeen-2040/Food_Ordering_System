# Use the official PHP 8.2 Apache base image
FROM php:8.2-apache

# Clear out any conflicting MPM configurations completely to prevent the AH00534 error
RUN rm -f /etc/apache2/mods-enabled/mpm_event.load \
    && rm -f /etc/apache2/mods-enabled/mpm_worker.load \
    && rm -f /etc/apache2/mods-enabled/mpm_prefork.load

# Explicitly enable only mpm_prefork (required for standard PHP execution)
RUN ln -s /etc/apache2/mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load \
    && ln -s /etc/apache2/mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf

# Install the MySQLi PHP extension required for database connectivity
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy the project files to the default Apache web root
COPY . /var/www/html/

# Set correct permissions so Apache can read/write files
RUN chown -R www-data:www-data /var/www/html/
