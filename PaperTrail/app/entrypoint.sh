#!/bin/bash

# Wait for database to be ready
echo "Waiting for database to be ready..."
while ! mysqladmin ping -h db -u root -p$MYSQL_ROOT_PASSWORD --silent --ssl=0; do
    sleep 1
done

echo "Database is ready!"

# Copy flags to their proper locations
echo "Setting up flags..."

# Copy user flag
if [ -f "/flags/user_flag.txt" ]; then
    cp /flags/user_flag.txt /home/ctfuser/user_flag.txt
    chown ctfuser:ctfuser /home/ctfuser/user_flag.txt
    chmod 600 /home/ctfuser/user_flag.txt
    echo "User flag copied to /home/ctfuser/user_flag.txt"
else
    echo "Warning: User flag not found at /flags/user_flag.txt"
fi

# Copy root flag
if [ -f "/flags/root_flag.txt" ]; then
    cp /flags/root_flag.txt /root/root_flag.txt
    chmod 600 /root/root_flag.txt
    echo "Root flag copied to /root/root_flag.txt"
else
    echo "Warning: Root flag not found at /flags/root_flag.txt"
fi

# Start SSH service
echo "Starting SSH service..."
service ssh start

# Start Apache in foreground
echo "Starting Apache..."
exec apache2ctl -D FOREGROUND
