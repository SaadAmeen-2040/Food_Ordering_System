# Use the official PHP 8.2 Apache base image
FROM php:8.2-apache

# Install the MySQLi PHP extension required for database connectivity
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Disable conflicting MPM modules and enable only mpm_prefork
RUN a2dismod mpm_worker mpm_event || true && a2enmod mpm_prefork

# Enable Apache mod_rewrite (useful for .htaccess and custom routing)
RUN a2enmod rewrite

# Copy the project files to the default Apache web root
COPY . /var/www/html/

# Set correct permissions so Apache (www-data) can read/write files and handle uploads
RUN chown -R www-data:www-data /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Create a startup script to initialize the database on container start
RUN cat > /usr/local/bin/entrypoint.sh << 'EOF'
#!/bin/bash
set -e

# Run database initialization if MySQL is available
php /var/www/html/db/init.php || true

# Start Apache in the foreground
exec apache2-foreground
EOF

RUN chmod +x /usr/local/bin/entrypoint.sh

# Expose port 80 (standard Apache HTTP port)
EXPOSE 80

# Start Apache with the entrypoint script
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

