# School LMS deployment

## Recommended platform

Deploy the application with the included Dockerfile on Render, Railway, a VPS, or any Docker-compatible host. Vercel is not suitable for this PHP/MySQL application because it uses persistent sessions and writable image uploads.

## Production environment variables

Set these as environment variables on the application service:

```text
APP_ENV=production
APP_URL=https://your-domain.example
DB_HOST=your-mysql-host
DB_NAME=school_lms
DB_USER=your-database-user
DB_PASS=your-database-password
```

## MySQL setup

1. Create the `school_lms` database.
2. Import `database.sql` before starting the application.
3. Create a separate runtime database user with only the permissions required by the app.
4. Do not expose MySQL publicly.

## InfinityFree (no Docker)

1. Create a MySQL database in the InfinityFree panel and import `database.sql` with phpMyAdmin.
2. Upload all files to `htdocs` (FTP or file manager).
3. On the server, copy `includes/config.local.example.php` to `includes/config.local.php` and fill in your database details and `APP_URL` (HTTPS).
4. Create the first admin account privately, then delete the `_add_*.php` scripts.
5. `.htaccess` already blocks scripts, SQL files and PHP execution in uploads.

## Docker deployment

Build and run the application image:

```bash
docker build -t school-lms .
docker run --name school-lms -p 8080:80 \
  -e APP_ENV=production \
  -e APP_URL=http://localhost:8080 \
  -e DB_HOST=mysql-host \
  -e DB_NAME=school_lms \
  -e DB_USER=school-lms-user \
  -e DB_PASS=replace-me \
  school-lms
```

The health endpoint is `/health.php`.

## Local Docker test

```bash
docker compose up --build
```

Open `http://localhost:8080`.

## Production requirements

- Use HTTPS.
- Mount `/var/www/html/assets/uploads` on persistent storage.
- Back up MySQL regularly.
- Provision the initial administrator privately.
- Remove or restrict the `_add_*.php` maintenance scripts after use.
- Validate uploads, sessions, login redirects, and database access before publishing.
