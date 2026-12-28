<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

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
