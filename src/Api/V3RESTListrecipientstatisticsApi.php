<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3ListrecipientstatisticsIdResponse200, GetV3ListrecipientstatisticsResponse200};
use \MailjetSDK\Query\GetV3ListrecipientstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTListrecipientstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3ListrecipientstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ListrecipientstatisticsResponse200 {
        /** @var GetV3ListrecipientstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/listrecipientstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ListrecipientstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByListrecipientID(
        int $listrecipient_ID,
        ?Connector $connector = null,
    ): GetV3ListrecipientstatisticsIdResponse200 {
        /** @var GetV3ListrecipientstatisticsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/listrecipientstatistics/{listrecipient_ID}',
            path: new UriParams(['listrecipient_ID' => $listrecipient_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ListrecipientstatisticsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
