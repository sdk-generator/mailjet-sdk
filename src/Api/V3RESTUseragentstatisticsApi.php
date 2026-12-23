<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3UseragentstatisticsResponse200;
use \MailjetSDK\Query\GetV3UseragentstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTUseragentstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3UseragentstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3UseragentstatisticsResponse200 {
        /** @var GetV3UseragentstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/useragentstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3UseragentstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
