# Use Debian with PHP and Apache - more control over what gets installed
FROM debian:bookworm

# Install Apache and PHP 8.2
RUN apt-get update && apt-get install -y \
    apache2 \
    php8.2 \
    php8.2-mysqli \
    php8.2-common \
    libapache2-mod-php8.2 \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache modules
RUN a2enmod php8.2 \
    && a2enmod rewrite \
    && a2enmod dir \
    && a2enmod mime

# Disable mpm_event and worker if they exist, keep only prefork
RUN a2dismod mpm_event mpm_worker 2>/dev/null || true
RUN a2enmod mpm_prefork

# Copy the project files to the Apache web root
COPY . /var/www/html/

# Set correct permissions
RUN chown -R www-data:www-data /var/www/html/ \
    && chmod -R 755 /var/www/html/

# Enable the default Apache site
RUN a2ensite 000-default

# Create Apache PID directory
RUN mkdir -p /var/run/apache2

WORKDIR /var/www/html/

# Start Apache in foreground
CMD ["apache2ctl", "-D", "FOREGROUND"]

