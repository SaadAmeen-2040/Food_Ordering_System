# Use the official PHP 8.2 Apache base image
FROM php:8.2-apache

# Install the MySQLi PHP extension required for database connectivity
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable Apache mod_rewrite (useful for .htaccess and custom routing)
RUN a2enmod rewrite

# Configure Apache to listen on the dynamic port assigned by Railway ($PORT environment variable)
RUN sed -i 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf && \
    sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g' /etc/apache2/sites-available/000-default.conf

# Copy the project files to the default Apache web root
COPY . /var/www/html/

# Set correct permissions so Apache (www-data) can read/write files and handle uploads
RUN chown -R www-data:www-data /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Expose port (standardized to $PORT)
EXPOSE 80

# Start Apache in the foreground
CMD ["apache2-foreground"]
