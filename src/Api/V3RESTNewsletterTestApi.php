<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{NewNewsletterTest, PostV3NewsletterIdTestResponse201};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTNewsletterTestApi extends MailjetSDK
{
    public static function postByNewsletterID(
        int $newsletter_ID,
        NewNewsletterTest|null $body = null,
        ?Connector $connector = null,
    ): PostV3NewsletterIdTestResponse201 {
        /** @var PostV3NewsletterIdTestResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/newsletter/{newsletter_ID}/test',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3NewsletterIdTestResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
