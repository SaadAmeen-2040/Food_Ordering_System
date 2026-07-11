# Use the official PHP 8.2 Apache base image
FROM php:8.2-apache

# Disable all MPM modules except mpm_prefork to avoid "More than one MPM loaded" error
RUN a2dismod mpm_event mpm_worker || true

# Enable mpm_prefork (default for Apache with PHP)
RUN a2enmod mpm_prefork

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

