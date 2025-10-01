#!/bin/bash

# Backup script - intentionally vulnerable for CTF
# This script can be exploited via PATH manipulation

# Create backup directory if it doesn't exist
mkdir -p /backup

# VULNERABLE: Uses 'tar' without absolute path
# This allows PATH manipulation to execute malicious binary
# The script sources user's .profile which can modify PATH
if [ -f "$HOME/.profile" ]; then
    source "$HOME/.profile"
fi

# Create backup using tar (vulnerable to PATH manipulation)
tar -czf /backup/backup.tar "$1"

echo "Backup created: /backup/backup.tar"
echo "Contents: $1"
