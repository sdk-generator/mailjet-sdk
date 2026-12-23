<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3BouncestatisticsIdResponse200, GetV3BouncestatisticsResponse200};
use \MailjetSDK\Query\GetV3BouncestatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTBouncestatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3BouncestatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3BouncestatisticsResponse200 {
        /** @var GetV3BouncestatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/bouncestatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3BouncestatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMessageID(
        int $message_ID,
        ?Connector $connector = null,
    ): GetV3BouncestatisticsIdResponse200 {
        /** @var GetV3BouncestatisticsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/bouncestatistics/{message_ID}',
            path: new UriParams(['message_ID' => $message_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3BouncestatisticsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
