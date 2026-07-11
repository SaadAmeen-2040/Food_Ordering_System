# Use official PHP 8.2 Apache image
FROM php:8.2-apache

# Install MySQLi extension
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable required Apache modules
RUN a2enmod rewrite

# Remove any problematic MPM configurations from the base image
# Disable mpm_event if it exists
RUN a2dismod mpm_event 2>/dev/null || true

# Disable mpm_worker if it exists  
RUN a2dismod mpm_worker 2>/dev/null || true

# Explicitly ensure only mpm_prefork is enabled
RUN a2enmod mpm_prefork

# Create Apache config to listen on the PORT environment variable
RUN echo "Listen 80" > /etc/apache2/ports.conf

# Copy application files
COPY . /var/www/html/

# Set permissions for Apache
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/

# Enable default site
RUN a2ensite 000-default

WORKDIR /var/www/html

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/index.php || exit 1

# Start Apache in foreground
CMD ["apache2-foreground"]

