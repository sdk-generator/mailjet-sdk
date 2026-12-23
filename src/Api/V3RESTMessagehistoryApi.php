<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3MessagehistoryIdResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTMessagehistoryApi extends MailjetSDK
{
    public static function getByMessageID(
        int $message_ID,
        ?Connector $connector = null,
    ): GetV3MessagehistoryIdResponse200 {
        /** @var GetV3MessagehistoryIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/messagehistory/{message_ID}',
            path: new UriParams(['message_ID' => $message_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3MessagehistoryIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
