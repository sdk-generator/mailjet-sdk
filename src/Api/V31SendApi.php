<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{NewSendAPIv31Send, PostSendV31Response201};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V31SendApi extends MailjetSDK
{
    public static function post(
        NewSendAPIv31Send $body,
        ?Connector $connector = null,
    ): PostSendV31Response201 {
        /** @var PostSendV31Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3.1/send',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostSendV31Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
