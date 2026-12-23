<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3ListstatisticsIdResponse200, GetV3ListstatisticsResponse200};
use \MailjetSDK\Query\GetV3ListstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTListstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3ListstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ListstatisticsResponse200 {
        /** @var GetV3ListstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/liststatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ListstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByListID(
        int $list_ID,
        ?Connector $connector = null,
    ): GetV3ListstatisticsIdResponse200 {
        /** @var GetV3ListstatisticsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/liststatistics/{list_ID}',
            path: new UriParams(['list_ID' => $list_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ListstatisticsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
