# EcoHunt

EcoHunt is a Telegram-first community product for Warsaw and nearby towns.
Users can photograph abandoned reusable items, add a category and description,
select an exact map location, and publish the finding into the current Telegram
group through the EcoHunt bot.

## Repository structure

```text
public/
  index.php
  _bootstrap.php
  .htaccess
  api/
    health.php
  assets/
    css/
      app.css
    js/
      app.js
      api.js
      camera.js
      map.js
      state.js

private/
  .env.example
  bootstrap.php
  env.php
  config.php
  database.php
  response.php
  telegram.php
  telegram-auth.php
  database/
    schema.sql
  scripts/
    setup-database.php
  storage/
    tmp/
      .gitkeep
```

## Deployment mapping

This repository is designed for Apache shared hosting where public web files and
private application files live outside each other.

| Repository path | Server path |
| --- | --- |
| `public/*` | `/public_html/ecohunt/` |
| `private/*` | `/ecohunt_private/` |

The `public/_bootstrap.php` file supports both local development and the shared
hosting layout:

- Local: `repository/public/_bootstrap.php` loads `repository/private/bootstrap.php`.
- Apache: `/public_html/ecohunt/_bootstrap.php` loads `/ecohunt_private/bootstrap.php`.

Private files must never be directly accessible through the browser.

## Environment configuration

The real environment file belongs only at:

```text
/ecohunt_private/.env
```

For local development, copy the example file:

```bash
cp private/.env.example private/.env
```

Never commit real credentials or production secrets. The committed
`private/.env.example` contains placeholders only.

Required production settings are:

- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`
- `TELEGRAM_BOT_TOKEN`

## Local setup

1. Install PHP 8.3 or newer with PDO MySQL enabled.
2. Create the local environment file:

   ```bash
   cp private/.env.example private/.env
   ```

3. Set local values in `private/.env`. For running without production secrets,
   use `APP_ENV=local`.
4. Create the MySQL database and update `DB_*` values.
5. Apply the database schema:

   ```bash
   php private/scripts/setup-database.php
   ```

6. Start PHP's local server from the repository root:

   ```bash
   php -S localhost:8080 -t public
   ```

7. Open the Mini App shell at `http://localhost:8080/` and the health endpoint at
   `http://localhost:8080/api/health.php`.

## Telegram bot

https://t.me/ecohunt_bot
