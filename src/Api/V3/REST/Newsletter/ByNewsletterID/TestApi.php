<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Newsletter\ByNewsletterID;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\NewNewsletterTest;
use \MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Test\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TestApi extends MailjetSDK
{
    public static function postByNewsletterID(
        int $newsletter_ID,
        NewNewsletterTest|null $body = null,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
