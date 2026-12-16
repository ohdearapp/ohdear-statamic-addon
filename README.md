# Oh Dear for Statamic

[![Latest Version on Packagist](https://img.shields.io/packagist/v/ohdearapp/ohdear-statamic-addon.svg)](https://packagist.org/packages/ohdearapp/ohdear-statamic-addon)
[![Tests](https://github.com/ohdearapp/ohdear-statamic-addon/actions/workflows/tests.yml/badge.svg)](https://github.com/ohdearapp/ohdear-statamic-addon/actions/workflows/tests.yml)

This addon shows your [Oh Dear](https://ohdear.app) results in the Statamic control panel.

You see these checks for one monitor:

- Uptime and downtime
- Broken links
- Mixed content
- Certificate health

The addon can also start a maintenance period in Oh Dear while you deploy. Oh Dear then does not alert you about that downtime.

You need an [Oh Dear](https://ohdear.app) account to use it.

## Requirements

- PHP 8.3 or higher
- Statamic 6
- Laravel 12 or 13

## Installation

Install the addon with Composer:

```bash
composer require ohdearapp/ohdear-statamic-addon
```

Then add your API token and your monitor ID to your `.env` file:

```env
OH_DEAR_API_KEY="your-api-token"
OH_DEAR_MONITOR_ID=123
```

You create an API token on the [API tokens page](https://ohdear.app/user/api-tokens) in Oh Dear.

You find the monitor ID in the URL of your monitor in Oh Dear. For `https://ohdear.app/monitors/123`, the ID is `123`.

## Configuration

The addon works without a config file. To change the config anyway, publish it:

```bash
php artisan vendor:publish --tag=oh-dear-config
```

This creates `config/oh-dear.php`. It has three settings:

| Setting | `.env` variable | What it does |
|---|---|---|
| `api_key` | `OH_DEAR_API_KEY` | Your Oh Dear API token. |
| `monitor_id` | `OH_DEAR_MONITOR_ID` | The monitor to show. |
| `auto_maintenance` | `OH_DEAR_AUTO_MAINTENANCE` | Start and stop maintenance periods for you. Off by default. |

## The control panel

The addon adds an "Oh Dear" item under Tools in the control panel. It has five pages:

- **Overview**: the status of the four checks.
- **Uptime**: uptime per day for the past 7 days, uptime per month for the past 12 months, and downtime for the past 6 months.
- **Broken links**: every broken link, with the page where Oh Dear found it.
- **Mixed content**: every insecure element, with the page where Oh Dear found it.
- **Certificate health**: the certificate details, the chain and the result of each certificate check.

Each page has a button that opens the full report in Oh Dear.

When Oh Dear cannot be reached, or when the API token or monitor ID is wrong, the pages show an error message. The error message tells you what to fix.

## The dashboard widget

The widget shows the status of the four checks on your dashboard. Add it in `config/statamic/cp.php`:

```php
'widgets' => [
    'oh_dear',
],
```

You can set a width, like any other widget:

```php
'widgets' => [
    ['type' => 'oh_dear', 'width' => 50],
],
```

## Permissions

The pages and the widget need the "View Oh Dear reports" permission. Super admins always have it.

To give it to other users, edit their role in the control panel under Users > Roles. You find the permission in the "Oh Dear" group.

## Maintenance periods

When you deploy, your site can be down for a moment. Oh Dear would see that downtime and alert you. A maintenance period stops that.

### Automatic maintenance periods

Turn this on in your `.env` file:

```env
OH_DEAR_AUTO_MAINTENANCE=true
```

Now `php artisan down` starts a maintenance period in Oh Dear. `php artisan up` stops it.

When Oh Dear cannot be reached, `php artisan down` and `php artisan up` still work. The addon only reports the error to your logs.

### Manual maintenance periods

You can also start and stop a maintenance period yourself:

```bash
php please ohdear:maintenance start
php please ohdear:maintenance stop
```

## Upgrading from jonassiewertsen/statamic-oh-dear

Version 3 is a new package. Follow these steps to upgrade.

1. Replace the package:

    ```bash
    composer remove jonassiewertsen/statamic-oh-dear
    composer require ohdearapp/ohdear-statamic-addon
    ```

2. If your code uses the PHP classes of the addon, change the namespace from `Jonassiewertsen\OhDear` to `OhDear\StatamicAddon`.

3. Rename `OH_DEAR_SITE_ID` to `OH_DEAR_MONITOR_ID` in your `.env` file. Version 3 still reads `OH_DEAR_SITE_ID` when `OH_DEAR_MONITOR_ID` is not set, so nothing breaks if you wait.

4. Version 2 published its config file to `config/statamic/oh-dear.php`, but never read it from there. Delete that file. If you need a config file, publish the new one with `php artisan vendor:publish --tag=oh-dear-config`.

5. If you published the translations of version 2, delete them and publish the new ones with `php artisan vendor:publish --tag=oh-dear-translations`.

6. If you overrode views of version 2 in `resources/views/vendor/oh-dear`, delete them. Version 3 has new views for the Statamic 6 control panel.

You keep these:

- `OH_DEAR_API_KEY` and `OH_DEAR_AUTO_MAINTENANCE`.
- The `oh_dear` widget in `config/statamic/cp.php`.
- The "show ohdear" permission on your roles.
- The `php please ohdear:maintenance` command.

Automatic maintenance periods did not work in version 2 on Laravel 9 and higher. They work again in version 3.

## Testing

```bash
composer test
```

Check the code style and run static analysis:

```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse
```

The tests fake the Oh Dear API. They never call the real API.

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed in each version.

## Credits

[Jonas Siewertsen](https://github.com/jonassiewertsen) built this addon and looked after it for years. Thank you, Jonas! We at Oh Dear now maintain it.

## License

This addon is open source under the [MIT license](LICENSE).
