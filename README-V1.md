Here’s content you can put into `INSTALLATIONS.md` in `test/app/public/wp-content/plugins/wp-plugin-unittest` (you can copy‑paste and tweak names/paths as needed).

---

## Installing and Running PHPUnit for WordPress Plugin Unit Tests

This document explains how to install PHPUnit, set up the WordPress test environment, and run the unit tests for this plugin. It also includes notes specific to **Local by Flywheel (WP Local)**.

Where possible, links point to the official **WordPress Handbooks**.

---

### 1. Prerequisites

- **PHP CLI** installed and available in your `PATH`.
- **Composer** (recommended) or ability to install PHPUnit globally.
- A **MySQL/MariaDB** database server (Local by Flywheel provides this automatically).
- A working **WordPress installation** where this plugin is located.

For background, see:

- [**PHPUnit in WordPress Core Handbook**](https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/)

- [**Writing PHPUnit Tests for WordPress**](https://make.wordpress.org/core/handbook/testing/automated-testing/writing-phpunit-tests/)

- [**Plugin Integration Tests with WP‑CLI**](https://make.wordpress.org/cli/handbook/how-to/plugin-unit-tests/)

---

### 2. Installing PHPUnit

You can install PHPUnit either **per project (recommended, via Composer)** or **globally**.

#### 2.1. Install via Composer (per project)

From your WordPress root (or the plugin project root if it has its own `composer.json`):

```bash
composer require --dev phpunit/phpunit
```

After this, PHPUnit will be available as:

```bash
vendor/bin/phpunit
```

This is the recommended way because:

- It keeps PHPUnit version pinned per project.
- It avoids conflicts with other global versions.

#### 2.2. Global PHPUnit (alternative)

If you prefer a global install (not recommended for long‑term projects):

```bash
# Example; adjust to a supported version for your PHP
wget -O phpunit https://phar.phpunit.de/phpunit-9.phar
chmod +x phpunit
sudo mv phpunit /usr/local/bin/phpunit
```

Then you can run:

```bash
phpunit --version
```

Make sure the PHPUnit version matches both your **PHP** version and the **WordPress** testing recommendations in the Handbook.

---

### 3. Setting Up the WordPress Test Suite

The WordPress test suite provides the bootstrap files and test database setup that your plugin tests rely on.

If you are following the standard WordPress approach, see:

- [**PHPUnit Test Environment for WordPress**](https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/#setting-up-the-test-environment)
  

Typical setup (if you are using the WordPress core test suite or a scaffolding similar to `wp scaffold plugin-tests`):

1. Ensure you have a WordPress installation.
2. Ensure `wp-tests-config.php` is present and configured (see section 4).
3. Ensure the `wordpress-develop` test suite and `tests/phpunit` files are installed, or that your plugin uses its own `bin/install-wp-tests.sh` style script.

If this plugin already includes a `phpunit.xml` and `tests/` directory (as in this project), PHPUnit will read configuration from `phpunit.xml` automatically.

---

### 4. Database Configuration for Tests

Unit/integration tests run against a **separate test database**.  
Do **not** point tests to your main production/local WordPress database.

#### 4.1. Create a Test Database

Create a dedicated database, for example `wordpress_test`:

```sql
CREATE DATABASE wordpress_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

In Local by Flywheel, you can:

- Open the site in Local.
- View database credentials (host, username, password, database).
- Create an additional database if needed (via Adminer, TablePlus, or command line inside the Site Shell).

#### 4.2. Configure `wp-tests-config.php`

You usually have a `wp-tests-config.php` file (either in `wordpress-develop` or in your plugin’s tests directory). Set it to use your test DB:

```php
define( 'DB_NAME', 'wordpress_test' );
define( 'DB_USER', 'your_db_user' );
define( 'DB_PASSWORD', 'your_db_password' );
define( 'DB_HOST', 'localhost' ); // or the host used by Local (often 'localhost' or '127.0.0.1')
define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );
```

Make sure:

- The **DB user** has full privileges on `wordpress_test`.
- The **host** matches what Local by Flywheel uses (check Local’s database tab or connection info).

The WordPress Handbook also covers database and config specifics:

- [**wp-tests-config.php Sample (WordPress Core)**](https://develop.wordpress.org/reference/files/wp-tests-config-sample-php/)

---

### 5. Running Tests in Local by Flywheel (WP Local)

When using **Local by Flywheel**, you must run PHP and PHPUnit commands from the **Site Shell** to ensure they use the correct PHP, database host, and environment.

#### 5.1. Open Site Shell

1. Open **Local**.
2. Select your site (e.g. `test`).
3. Click **“Open Site Shell”** (or similar button).

This opens a terminal already configured with:

- The correct **PHP binary**.
- The correct **database hostname/port** (often via a socket or Local’s internal network).
- The site’s root directory.

#### 5.2. Navigate to the Plugin Directory

From the Site Shell:

```bash
cd app/public/wp-content/plugins/wp-plugin-unittest
```

Verify you see:

- `phpunit.xml`
- `tests/`
- Your plugin main file, etc.

#### 5.3. Run PHPUnit from the Site Shell

If using Composer in the project (recommended):

```bash
vendor/bin/phpunit
```

If using a global PHPUnit:

```bash
phpunit
```

If your `phpunit.xml` is at the project root (`wp-plugin-unittest/phpunit.xml`), PHPUnit will automatically pick it up; otherwise, specify it:

```bash
vendor/bin/phpunit -c phpunit.xml
```

---

### 6. Typical Commands and Flow

#### 6.1. First‑time setup summary

From the Site Shell:

```bash
# 1. Install Composer dependencies (if the project has composer.json)
cd app/public/wp-content/plugins/wp-plugin-unittest
composer install  # or composer require --dev phpunit/phpunit if not present

# 2. Ensure test DB exists
# (create `wordpress_test` database if needed via Local’s DB tools or MySQL CLI)

# 3. Check / adjust wp-tests-config.php for DB connection
# (make sure DB_NAME, DB_USER, DB_PASSWORD, DB_HOST are correct for Local)
```

#### 6.2. Running the test suite

After setup is complete, in the plugin directory:

```bash
vendor/bin/phpunit          # If installed via Composer
# or
phpunit                     # If installed globally
```

To run a specific test file:

```bash
vendor/bin/phpunit tests/test-user.php
```

To get more verbose output:

```bash
vendor/bin/phpunit --verbose
```

---

### 7. Additional Notes & References

- [**WordPress Core PHPUnit Handbook**](https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/)

- [**Writing PHPUnit Tests in WordPress**](https://make.wordpress.org/core/handbook/testing/automated-testing/writing-phpunit-tests/)

- [**WP‑CLI Plugin Tests (scaffolding, examples)**](https://make.wordpress.org/cli/handbook/how-to/plugin-unit-tests/)

- [**How to add automated unit tests to your WordPress plugin (WordPress Developer Blog)**](https://developer.wordpress.org/news/2025/12/how-to-add-automated-unit-tests-to-your-wordpress-plugin/)

---

If you tell me which parts of the current `wp-plugin-unittest` structure you want referenced explicitly (e.g., exact `phpunit.xml` contents or `tests/test-user.php`), I can tailor this file even more precisely to your setup.