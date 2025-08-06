# MailHog Basic Authentication Setup

This directory contains the authentication configuration for MailHog when running in staging or production environments.

## Setup Instructions

1. **Generate a bcrypted password** for your desired username:
   ```bash
   docker run --rm mailhog/mailhog bcrypt your-secure-password
   ```
   
   This will output a bcrypted hash like: `$2a$04$qxRo.ftVgZ2u7oebAWcu8eO/tF2OYnscO0A8TlXyCgIrEJfE3r3N.`

2. **Create the auth.txt file** in this directory with your username and bcrypted password:
   ```
   username:$2a$04$qxRo.ftVgZ2u7oebAWcu8eO/tF2OYnscO0A8TlXyCgIrEJfE3r3N.
   ```
   
   You can add multiple users, one per line.

3. **Enable authentication** by ensuring your `docker-compose.override.yml` includes:
   ```yaml
   mailhog:
     command: ["-auth-file=/auth/auth.txt"]
     volumes:
       - ./mailhog/auth.txt:/auth/auth.txt:ro
   ```

4. **Restart MailHog**:
   ```bash
   docker-compose restart mailhog
   ```

## Accessing MailHog

Once authentication is enabled, you'll need to provide the username and password when accessing:
- Web UI: http://localhost:8025
- API endpoints

## Security Notes

- Never commit the `auth.txt` file to version control
- Use strong passwords for staging/production environments
- The default bcrypt difficulty is 4 (suitable for web UI performance)