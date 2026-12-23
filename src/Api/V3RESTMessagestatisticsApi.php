<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3MessagestatisticsIdResponse200, GetV3MessagestatisticsResponse200};
use \MailjetSDK\Query\GetV3MessagestatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTMessagestatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3MessagestatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3MessagestatisticsResponse200 {
        /** @var GetV3MessagestatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/messagestatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3MessagestatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMessageID(
        int $message_ID,
        ?Connector $connector = null,
    ): GetV3MessagestatisticsIdResponse200 {
        /** @var GetV3MessagestatisticsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/messagestatistics/{message_ID}',
            path: new UriParams(['message_ID' => $message_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3MessagestatisticsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
