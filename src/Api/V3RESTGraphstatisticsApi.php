<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3GraphstatisticsResponse200;
use \MailjetSDK\Query\GetV3GraphstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTGraphstatisticsApi extends MailjetSDK
{
    public static function get(
        GetV3GraphstatisticsQuery $query,
        ?Connector $connector = null,
    ): GetV3GraphstatisticsResponse200 {
        /** @var GetV3GraphstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/graphstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3GraphstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
