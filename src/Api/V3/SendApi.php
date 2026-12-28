<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\NewMessageSendAPIv3Send;
use \MailjetSDK\DTOs\V3\Send\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SendApi extends MailjetSDK
{
    public static function post(
        NewMessageSendAPIv3Send $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/send',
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
