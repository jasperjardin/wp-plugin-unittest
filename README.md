## Installing and Running PHPUnit for `wp-plugin-unittest`

This document explains how this project’s PHPUnit test setup works and how to run it, including:

- `composer.json`
- `phpunit.xml`
- `tests/bootstrap.php`
- `tests/test-user.php`
- `tests/test-example.php`
- Database and WordPress test configuration
- Notes for running in **Local by Flywheel (WP Local)**

Official references from the WordPress Handbooks:

- **PHPUnit in WordPress Core Handbook**  
   [See Here](https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/)

- **Writing PHP Tests for WordPress**  
   [See Here](https://make.wordpress.org/core/handbook/testing/automated-testing/writing-phpunit-tests/)

- **Plugin Integration Tests with WP‑CLI** (general plugin testing concepts)  
   [See Here](https://make.wordpress.org/cli/handbook/how-to/plugin-unit-tests/)

---

### 1. Project Dependencies (`composer.json`)

This project uses Composer to install both WordPress and the testing tools needed for PHPUnit.

Relevant section from `composer.json`:

```json
"require-dev": {
  "phpunit/phpunit": "^9.0",
  "wp-phpunit/wp-phpunit": "^6.0",
  "yoast/phpunit-polyfills": "^1.0"
}
```

- **`phpunit/phpunit`**: The PHPUnit testing framework.
- **`wp-phpunit/wp-phpunit`**: Provides the WordPress testing environment, including `WP_UnitTestCase`, test factories, and bootstrap files.
- **`yoast/phpunit-polyfills`**: Ensures compatibility between different PHPUnit versions and PHP versions, matching what WordPress core does.

There is also a Composer script:

```json
"scripts": {
  "test": "phpunit"
}
```

This lets you run tests via:

```bash
composer test
```

#### 1.1. Install dependencies

From the project root (`wp-plugin-unittest`):

```bash
composer install
```

This will:

- Install WordPress (via `roots/wordpress`) into `vendor/`.
- Install PHPUnit, `wp-phpunit/wp-phpunit`, and Yoast PHPUnit polyfills into `vendor/`.
- Make `vendor/bin/phpunit` available.

---

### 2. PHPUnit Configuration (`phpunit.xml`)

The `phpunit.xml` file controls how PHPUnit runs tests in this project:

```xml
<phpunit
    bootstrap="tests/bootstrap.php"
    backupGlobals="false"
    colors="true"
    convertErrorsToExceptions="true"
    convertNoticesToExceptions="true"
    convertWarningsToExceptions="true"
>
    <testsuites>
        <testsuite name="unit">
            <directory prefix="test-" suffix=".php">./tests/</directory>
        </testsuite>
    </testsuites>

    <php>
        <env name="WP_PHPUNIT__TESTS_CONFIG" value="tests/wp-config.php" />
    </php>
</phpunit>
```

Key points:

- **`bootstrap="tests/bootstrap.php"`**  
  PHPUnit will load `tests/bootstrap.php` first. That bootstrap file sets up Composer and the WordPress test environment.

- **Testsuite configuration**  
  All test files in `tests/` matching the pattern `test-*.php` are automatically included.

- **Environment variable `WP_PHPUNIT__TESTS_CONFIG`**  
  Sets the path to the test configuration file:

  ```xml
  <env name="WP_PHPUNIT__TESTS_CONFIG" value="tests/wp-config.php" />
  ```

  This is used by `wp-phpunit/wp-phpunit` to find your **test database** and any special WordPress test settings.

---

### 3. Bootstrap File (`tests/bootstrap.php`)

`tests/bootstrap.php` is the main entry point for the test environment:

```php
<?php

/**
 * PHPUnit bootstrap file
 */

// Composer autoloader must be loaded before WP_PHPUNIT__DIR will be available
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Give access to tests_add_filter() function.
require_once getenv('WP_PHPUNIT__DIR') . '/includes/functions.php';

tests_add_filter('muplugins_loaded', function () {
    // test set up, plugin activation, etc.

});

// Start up the WP testing environment.
require getenv('WP_PHPUNIT__DIR') . '/includes/bootstrap.php';
```

What this does:

- **Loads Composer autoloader**  
  `vendor/autoload.php` must be loaded first so the `wp-phpunit/wp-phpunit` package is available and the `WP_PHPUNIT__DIR` environment variable is defined.

- **Loads WordPress test helper functions**  
  `tests_add_filter()` is provided by the WordPress test suite. It lets you perform setup tasks before WordPress is fully loaded (such as loading and activating your plugin, or registering hooks).

- **`tests_add_filter('muplugins_loaded', ...)`**  
  This is where you would:

  - Load your plugin file.
  - Set up any global state needed for tests.

- **Bootstraps WordPress test environment**  
  Finally, `includes/bootstrap.php` from the `wp-phpunit/wp-phpunit` package loads a special WordPress instance designed for testing.

---

### 4. Test Files

#### 4.1. Example Test (`tests/test-example.php`)

```php
<?php

class Example_Test extends WP_UnitTestCase
{

    function test_it_works()
    {
        $this->assertTrue(function_exists('do_action'));
    }

    function test_wp_phpunit_is_loaded_via_composer()
    {
        $this->assertStringStartsWith(
            dirname(__DIR__) . '/vendor/',
            getenv('WP_PHPUNIT__DIR')
        );

        $this->assertStringStartsWith(
            dirname(__DIR__) . '/vendor/',
            (new ReflectionClass('WP_UnitTestCase'))->getFileName()
        );
    }
}
```

This file shows:

- **Basic WordPress test**: `do_action()` exists, proving the WordPress bootstrap loaded correctly.
- **Composer‑based test environment**: Confirms `WP_PHPUNIT__DIR` and `WP_UnitTestCase` are located under `vendor/`, verifying that the `wp-phpunit/wp-phpunit` package is in use.

#### 4.2. User Test (`tests/test-user.php`)

```php
<?php

/**
 * Test user functionality
 */
class TestUser extends WP_UnitTestCase
{
    private $user_id;

    public function setUp(): void
    {
        parent::setUp();

        $user_data = [
            'role'         => 'administrator',
            'user_login'   => 'admin2',
            'user_pass'    => 'admin2',
            'user_email'   => 'admin@admin.com',
        ];

        // Check if user exists
        $user = get_user_by('login', $user_data['user_login']);

        if ($user) {
            $this->user_id = $user->ID;
            fwrite(STDOUT, "\n\033[32mUser already exists: " . $this->user_id . "\033[0m\n");
            return;
        }

        $user_id_or_error = wp_insert_user($user_data);

        if (is_wp_error($user_id_or_error)) {
            error_log($user_id_or_error->get_error_message());
            $this->fail('User creation failed: ' . $user_id_or_error->get_error_message());
        } else {
            $this->user_id = $user_id_or_error;
            fwrite(STDOUT, "\n\033[32mUser created: " . $this->user_id . "\033[0m\n");
        }
    }

    public function tearDown(): void
    {
        wp_delete_user($this->user_id);
        parent::tearDown();
    }

    public function test_user_role(): void
    {
        $user = get_user_by('id', $this->user_id);
        if (!$user) {
            $this->fail('Failed to retrieve user by ID.');
        } else {
            $this->assertContains('administrator', $user->roles, 'User role is administrator.');
            fwrite(STDOUT, "\n\033[32mSUCCESS: User role is administrator.\033[0m\n");
            error_log('UserTest: ' . print_r($user, true));
        }
    }

    public function test_user_email(): void
    {
        $user = get_user_by('id', $this->user_id);
        if (!$user) {
            $this->fail('Failed to retrieve user by ID.');
        } else {
            $this->assertEquals('admin@admin.com', $user->user_email, 'User email is valid.');
            fwrite(STDOUT, "\n\033[32mSUCCESS: User email is valid.\033[0m\n");
        }
    }
}
```

This test demonstrates:

- How to use **`setUp()`** and **`tearDown()`** for per‑test setup/cleanup.
- How to create and delete WordPress users in test cases.
- How to use `WP_UnitTestCase` assertions (`assertContains`, `assertEquals`).
- How to print messages to the console using `STDOUT` in color.

---

### 5. Test WordPress Configuration (`tests/wp-config.php`)

The `phpunit.xml` file sets:

```xml
<env name="WP_PHPUNIT__TESTS_CONFIG" value="tests/wp-config.php" />
```

This means `wp-phpunit/wp-phpunit` will load `tests/wp-config.php` to determine:

- The **test database** (`DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST`).
- Any other special test constants you need.

Typical content follows the pattern from the official sample:

- **WordPress `wp-tests-config-sample.php` (reference)**  
   [See Here](https://develop.wordpress.org/reference/files/wp-tests-config-sample-php/)

Make sure that:

- `DB_NAME` points to your **test database** (not your production or main local DB).
- `DB_HOST`, `DB_USER`, and `DB_PASSWORD` match what your environment (Local by Flywheel) uses.
- The database exists and the user has privileges to create/drop tables.

---

### 6. Database Setup

#### 6.1. Create a dedicated test database

Create a separate database for tests, for example `wordpress_test`:

```sql
CREATE DATABASE wordpress_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

In Local by Flywheel you can:

- Open the site in Local.
- Go to the **Database** tab (or open Adminer/TablePlus/etc.).
- Run the `CREATE DATABASE` statement or create a DB via UI.
- Note the host, username, password, and port that Local uses.

#### 6.2. Configure `tests/wp-config.php`

In `tests/wp-config.php`, set these values to match your Local site’s DB credentials:

```php
define( 'DB_NAME', 'wordpress_test' );
define( 'DB_USER', 'local_db_user' );
define( 'DB_PASSWORD', 'local_db_password' );
define( 'DB_HOST', 'localhost' ); // or as provided by Local
define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );
```

Do **not** point this file at your main site database; tests will create and drop tables, which can destroy data if pointed at the wrong DB.

---

### 7. Running Tests

You can run tests two ways:

- Directly via PHPUnit (`vendor/bin/phpunit`).
- Via Composer script (`composer test`).

#### 7.1. From any normal shell

From the plugin project root (`wp-plugin-unittest`):

```bash
# Install dependencies (first time)
composer install

# Run entire test suite
vendor/bin/phpunit

# Or via Composer script
composer test

# Run a specific test file
vendor/bin/phpunit tests/test-example.php
vendor/bin/phpunit tests/test-user.php
```

---

### 8. Running Tests in Local by Flywheel (WP Local)

When using **Local by Flywheel**, you should run tests from the **Site Shell** so that:

- You use Local’s PHP executable and extensions.
- The DB hostname/port and socket configuration are correct.

#### 8.1. Open Site Shell

1. Open the **Local** app.
2. Select your site (e.g. `test`).
3. Click **“Open Site Shell”**.

This opens a terminal where:

- The current directory is your site (usually `app/public`).
- PHP path and environment are configured to match the Local site.

#### 8.2. Navigate to the plugin directory

From the Site Shell:

```bash
cd app/public/wp-content/plugins/wp-plugin-unittest
```

#### 8.3. Install and run tests from Site Shell

```bash
# Install dependencies (once or when changed)
composer install

# Run all tests using Composer script
composer test

# Or run PHPUnit directly
vendor/bin/phpunit

# Run a single test file
vendor/bin/phpunit tests/test-user.php
vendor/bin/phpunit tests/test-example.php
```

Because `phpunit.xml` already points to `tests/bootstrap.php` and sets `WP_PHPUNIT__TESTS_CONFIG=tests/wp-config.php`, you don’t need extra flags.

If you’re using any environment variables or custom paths, make sure to define them in `phpunit.xml` or before the command in the Site Shell.

---

### 9. Summary of the Flow

1. **Install Composer dependencies**

   ```bash
   cd app/public/wp-content/plugins/wp-plugin-unittest
   composer install
   ```

2. **Create and configure the test database**

   - Create `wordpress_test` (or similar) DB.
   - Configure `tests/wp-config.php` with appropriate DB credentials.

3. **Ensure WordPress test suite is configured**

   - `wp-phpunit/wp-phpunit` is present in `vendor/`.
   - `phpunit.xml` uses `tests/bootstrap.php` and sets `WP_PHPUNIT__TESTS_CONFIG`.

4. **Run the tests**

   ```bash
   # From normal shell or Site Shell (Local)
   composer test
   # or
   vendor/bin/phpunit
   ```

5. **Inspect output**

   - Look for colored success/failure messages.
   - `tests/test-user.php` prints additional information to STDOUT when creating or reusing the test user.
   - Fix any failing tests and rerun.

---

### 10. Additional Notes & References

- **WordPress Core PHPUnit Handbook** [See Here](https://make.wordpress.org/core/handbook/testing/automated-testing/phpunit/)

- **Writing PHPUnit Tests in WordPress** [See Here](https://make.wordpress.org/core/handbook/testing/automated-testing/writing-phpunit-tests/)

- **WP‑CLI Plugin Tests (scaffolding, examples)** [See Here](https://make.wordpress.org/cli/handbook/how-to/plugin-unit-tests/)

- **How to add automated unit tests to your WordPress plugin (WordPress Developer Blog)** [See Here](https://developer.wordpress.org/news/2025/12/how-to-add-automated-unit-tests-to-your-wordpress-plugin/)

---

### 11. Why Do You Need a Full WordPress Installation Inside My Plugin/Theme?

When you see a “full WordPress installation” (or WordPress core files) inside your plugin/theme **it is only for development and testing**, not for production use.

---

#### What’s Actually Going On

- **WordPress core is used as a test fixture**  
  PHPUnit + the WordPress test suite need a real copy of WordPress core to:
  - Load hooks and functions (`do_action`, `add_filter`, etc.).
  - Provide `WP_UnitTestCase`, factories, and helpers.
  - Interact with a test database (creating posts, users, options, etc.).

- **Composer installs WordPress under `vendor/`**  
  When you use a dependency like `roots/wordpress` or `wp-phpunit/wp-phpunit`:
  - Composer downloads WordPress core into `vendor/`.
  - Your tests boot that copy of WordPress so they can run in isolation.
  - This copy is **not** meant to be shipped as part of your public plugin/theme zip.

---

#### Why This Is Beneficial

- **Isolated, reliable tests**  
  Tests always run against a known WordPress version, instead of whatever happens to be installed on a machine.

- **Reproducible development and CI**  
  Any contributor or CI server can run `composer install` and get:
  - The same WordPress core version.
  - The same PHPUnit and polyfills.
  - The same predictable test environment.

- **No extra manual setup**  
  You don’t need a separate global `wordpress-develop` checkout or a special local core install just for tests; the project is self‑contained.

---

#### Important: This Is Not Shipped to Users

- **End users don’t get a second WordPress**  
  When you build a release zip of your plugin/theme, you typically:
  - Exclude `vendor/` test‑only packages and WordPress dev files.
  - Ship only your plugin/theme code and any runtime dependencies you actually need.

- **The “full WordPress” inside your project exists only so PHPUnit can spin up WordPress in a controlled way and run your tests.**

---