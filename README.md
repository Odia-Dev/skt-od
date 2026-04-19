# WordPress + WooCommerce Starter (Smooth Checkout)

This repository now provides a runnable WordPress + WooCommerce stack with a custom checkout optimization plugin.

## What is included

- Dockerized local stack (WordPress, MySQL, and WP-CLI bootstrap runner).
- Automatic WooCommerce installation and activation.
- `skt-smooth-checkout` custom plugin with:
  - simplified checkout fields,
  - client-side required-field validation,
  - dynamic checkout refresh on field changes,
  - trust/reassurance content near the payment button,
  - free-shipping progress messaging in cart and checkout.

## Quick start

1. Copy environment values:

   ```bash
   cp .env.example .env
   ```

2. Start WordPress and MySQL:

   ```bash
   docker compose up -d db wordpress
   ```

3. Run bootstrap (installs WooCommerce and activates plugin):

   ```bash
   docker compose run --rm wpcli
   ```

4. Open site:

   - Storefront: http://localhost:8080
   - Admin: http://localhost:8080/wp-admin

   Default admin credentials are in `.env`.

## Local development notes

- Plugin source: `wordpress/wp-content/plugins/skt-smooth-checkout`
- If you want to reset everything:

  ```bash
  docker compose down -v
  ```
