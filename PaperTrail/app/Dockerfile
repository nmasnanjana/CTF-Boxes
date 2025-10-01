FROM php:8.1-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    openssh-server \
    sudo \
    mariadb-client \
    tar \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install mysqli

# Configure Apache
RUN a2enmod rewrite

# Configure SSH
RUN mkdir -p /var/run/sshd
RUN echo 'PermitRootLogin yes' >> /etc/ssh/sshd_config
RUN echo 'PasswordAuthentication yes' >> /etc/ssh/sshd_config

# Create ctfuser
RUN useradd -m -s /bin/bash ctfuser
RUN echo 'ctfuser:06HwkD78Zb' | chpasswd

# Set root password
RUN echo 'root:Y468SL1bkaAPf6q' | chpasswd

# Configure sudo for ctfuser
RUN echo 'ctfuser ALL=(root) NOPASSWD: /usr/local/bin/backup.sh' > /etc/sudoers.d/ctfuser-backup

# Copy and setup backup script
COPY app/backup.sh /usr/local/bin/backup.sh
RUN chmod 755 /usr/local/bin/backup.sh

# Copy website files
COPY src/ /var/www/html/

# Copy database initialization script
COPY app/init_db.sql /app/init_db.sql

# Copy entrypoint script
COPY app/entrypoint.sh /app/entrypoint.sh
RUN chmod +x /app/entrypoint.sh

# Create allowed directories for file manager
RUN mkdir -p /var/www/html/uploads /var/www/html/temp /tmp/uploads

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html
RUN chown -R www-data:www-data /tmp/uploads
RUN chmod -R 755 /tmp/uploads

# Create flags directory mount point
RUN mkdir -p /flags

# Expose ports
EXPOSE 80 22

# Set entrypoint
ENTRYPOINT ["/app/entrypoint.sh"]
