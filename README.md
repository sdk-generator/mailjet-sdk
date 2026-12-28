# Mailjet SDK for PHP

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/mailjet-sdk.svg)](https://packagist.org/packages/sdk-generator/mailjet-sdk)

**Mailjet contacts, lists, campaigns, templates and statistics as typed PHP.**

The Mailjet Email API v3 REST resources (API keys, contacts, contact lists, campaigns, templates, senders, statistics and more) generated from Mailjet's own OpenAPI document.

> Unofficial. Not affiliated with, endorsed by or supported by Mailjet. See [NOTICE.md](NOTICE.md).

## Runtime 4 preview

Import [`Item`](docs/OPERATIONS.md#dto-imports) from `MailjetSDK\DTOs\NewSendAPIv31Send\Messages`.

Use [`ItemTrackOpens`](docs/OPERATIONS.md#enum-example) for `NewSendAPIv31Send\Messages\Item::$TrackOpens`. The sections below describe the published Runtime 3 package.

## Why this SDK

- 151 operations with typed models and typed collections.
- Basic authentication handled from the API key and secret you configure.
- PHPStan-clean at the maximum level, so a wrong field name is caught before it runs.
- **Generated from the contract, never edited by hand.** `src/` is produced from `contract/mailjet.yaml` by [sdk-generator](https://github.com/sdk-generator/sdk-generator) on top of the shared [sdk-runtime](https://github.com/sdk-generator/sdk-runtime): when the contract changes you regenerate, you do not patch.
- **Typed end to end.** 151 operations with typed inputs and responses. A request is a model whose fields are checked where you assign them (PHP 8.4 property hooks); an answer is a model; a list is a typed collection. PHPStan at the maximum level reports no error on the whole SDK.
- **One way to fail.** An HTTP answer the contract does not declare as success is an `ApiException` that keeps the raw response and, when the API documents it, the decoded error as a model. Network failures keep their own type.
- **Production controls included.** PSR-18 HTTP client (Guzzle by default), timeouts (30 s / 10 s by default), retries with `Retry-After`, redirect policy, middleware and per-environment servers, all in one `Configuration` object.

## Install

PHP 8.4 or later. The package uses sdk-runtime 3.x.

```bash
composer require sdk-generator/mailjet-sdk
```

## Quick start

```php
<?php
use MailjetSDK\Configuration;
use MailjetSDK\MailjetAPISDK;
use MailjetSDK\V3\REST\Apikey;
use SDKGenerator\Runtime\Security\BasicAuthCredentials;
use SDKGenerator\Runtime\Security\SecurityCredentials;

$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials([
    'basicAuth' => new BasicAuthCredentials(
        username: getenv('MAILJET_API_KEY') ?: '',
        password: getenv('MAILJET_SECRET_KEY') ?: '',
    ),
]);
MailjetAPISDK::configure($configuration);

$keys = Apikey::get();

echo json_encode($keys), "\n";
```

The same example is in [examples/quickstart.php](examples/quickstart.php). Every operation is listed in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## What it covers

151 operations. The biggest areas:

| Area | Operations |
| --- | --- |
| `REST` | 149 |
| `send` | 2 |

## Handling errors

```php
use SDKGenerator\Runtime\ApiException;

try {
    // ... any call from the quick start
} catch (ApiException $e) {
    echo $e->response->status, "\n";   // the HTTP status
    echo $e->response->body, "\n";     // the raw body, always kept
    var_dump($e->error);                // the decoded error model, when the API documents one
}
```

## Configuration

`Configuration` is the only place to set anything: `baseUrl`, `securityCredentials`, `headers`, `timeout`, `connectTimeout`, `retryPolicy`, `redirectPolicy`, `middleware`, `httpClient` (any PSR-18 client), `serverVariables`. Use `Client::connect($configuration)` instead of the static facades when you need several independent connections.

## Good to know

- The checked-in contract includes `POST /v3.1/send`. The Runtime 4 preview exposes it as [`V31SendApi::post()`](src/Api/V31SendApi.php).
- The public SDK follows the API contract. Pin a compatible version and review the changelog before upgrading.
- The SDK has been checked against its contract (generation, static analysis, serialization of requests); it has not been run against the live service unless the section above says so. Use test credentials first.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://dev.mailjet.com/)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
