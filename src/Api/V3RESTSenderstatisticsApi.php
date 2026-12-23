<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3SenderstatisticsIdResponse200, GetV3SenderstatisticsResponse200};
use \MailjetSDK\Query\GetV3SenderstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTSenderstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3SenderstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3SenderstatisticsResponse200 {
        /** @var GetV3SenderstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/senderstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3SenderstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySenderID(
        int $sender_ID,
        ?Connector $connector = null,
    ): GetV3SenderstatisticsIdResponse200 {
        /** @var GetV3SenderstatisticsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/senderstatistics/{sender_ID}',
            path: new UriParams(['sender_ID' => $sender_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3SenderstatisticsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
