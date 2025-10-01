# PaperTrail CTF

A vulnerable web application designed for Capture The Flag (CTF) learning. This machine implements multiple security vulnerabilities in a staged progression.

## Quick Start

1. Build and run the containers:
   ```bash
   docker-compose build
   docker-compose up -d
   ```

2. Access the web application at `http://localhost:8080`

3. SSH access is available on port `2222`

## CTF Walkthrough

### Stage 1: SQL Injection
- Visit `http://localhost:8080` (redirects to login)
- Exploit SQL injection in the login form to extract password hashes
- The login query is vulnerable to classic string concatenation SQL injection

### Stage 2: Password Cracking
- Crack the MD5 hash for the `user` account
- Login with the cracked credentials

### Stage 3: Broken Access Control
- While logged in as `user`, access the admin-only `/files.php` page
- The access control check is intentionally weak and can be bypassed

### Stage 4: Command Injection
- Use the `dir` parameter in `/files.php` to perform command injection
- The file manager is restricted to web application directories only
- Read the backup config file to obtain SSH credentials

### Stage 5: SSH Access
- SSH into the container using the discovered credentials
- Find the user flag in `/home/ctfuser/user_flag.txt`

### Stage 6: Privilege Escalation
- Use `sudo -l` to discover the NOPASSWD entry for `/usr/local/bin/backup.sh`
- Exploit the backup script to gain root access
- Read the root flag in `/root/root_flag.txt`

## Credentials

- Website admin: `admin` / `fIVuh78o5Gfeh5S`
- Website user: `user` / `lausurpadora` (crackable MD5)
- SSH user: `ctfuser` / `06HwkD78Zb`
- SSH root: `root` / `Y468SL1bkaAPf6q`

## Vulnerabilities

1. **SQL Injection**: Unsafe string concatenation in login query
2. **Weak Password Hashing**: MD5 hash for user account
3. **Broken Access Control**: Insufficient role checking
4. **Command Injection**: Unsanitized user input in shell_exec
5. **Information Disclosure**: Backup config file with credentials
6. **Privilege Escalation**: Exploitable sudo script

## Stopping the CTF

```bash
docker-compose down
```

## Notes

This CTF machine is intentionally vulnerable for educational purposes. All vulnerabilities are documented in the source code for learning purposes.
