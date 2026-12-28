# Mailjet SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/mailjet-sdk.svg)](https://packagist.org/packages/sdk-generator/mailjet-sdk)

**Mailjet contacts, lists, campaigns, templates and statistics as typed PHP.**

The Mailjet Email API v3 REST resources (API keys, contacts, contact lists, campaigns, templates, senders, statistics and more) generated from Mailjet's own OpenAPI document.

> Unofficial. Not affiliated with, endorsed by or supported by Mailjet. See [NOTICE.md](NOTICE.md).

## Install

Version `0.5.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/mailjet-sdk:^0.5.0"
```

## Quick start

Use your public API key and secret for HTTP Basic authentication. This example prints the number of records without displaying any keys. Set `MAILJET_API_KEY` and `MAILJET_SECRET_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \MailjetSDK\Api\V3\REST\ApikeyApi;
use \SDKClient\Authentication\{Basic, Security};
use \SDKRuntime\Connector;

$key = getenv('MAILJET_API_KEY') ?: throw new RuntimeException('Set MAILJET_API_KEY.');
$secret = getenv('MAILJET_SECRET_KEY') ?: throw new RuntimeException('Set MAILJET_SECRET_KEY.');
$connector = new Connector(
    ApikeyApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['basicAuth' => new Basic($key, $secret)]),
);

$page = ApikeyApi::get(connector: $connector);
echo $page->Count, " records on this page\n";
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 151 calls and their signatures.

## Upgrading from 0.4.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/mailjet-sdk/blob/v0.4.0/README.md) covers the earlier release.

- Import resources from `MailjetSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\MailjetSDK\MailjetSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Use the enum declared on the property. See the [example](docs/OPERATIONS.md#enum-example).

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

151 operations. The table lists the largest areas.

| Area | Operations |
| --- | --- |
| `REST` | 149 |
| `send` | 2 |

## Good to know

- The checked-in contract includes `POST /v3.1/send`. Call it with [`V31\SendApi::post()`](src/Api/V31/SendApi.php).
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://dev.mailjet.com/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
