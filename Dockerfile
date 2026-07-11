# Use the official PHP 8.2 Apache base image
FROM php:8.2-apache

# First, disable all conflicting MPM modules before Apache starts
# Remove symbolic links in mods-enabled that point to conflicting MPMs
RUN rm -f /etc/apache2/mods-enabled/mpm_event.load \
    && rm -f /etc/apache2/mods-enabled/mpm_event.conf \
    && rm -f /etc/apache2/mods-enabled/mpm_worker.load \
    && rm -f /etc/apache2/mods-enabled/mpm_worker.conf

# Ensure mpm_prefork is enabled
RUN ln -sf /etc/apache2/mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load \
    && ln -sf /etc/apache2/mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf

# Install the MySQLi PHP extension required for database connectivity
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable Apache mod_rewrite (useful for .htaccess and custom routing)
RUN a2enmod rewrite

# Copy the project files to the default Apache web root
COPY . /var/www/html/

# Set correct permissions so Apache (www-data) can read/write files and handle uploads
RUN chown -R www-data:www-data /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Start Apache in the foreground (Railway will handle port assignment)
CMD ["apache2-foreground"]

