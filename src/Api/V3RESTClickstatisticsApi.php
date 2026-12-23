<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3ClickstatisticsResponse200;
use \MailjetSDK\Query\GetV3ClickstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTClickstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3ClickstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ClickstatisticsResponse200 {
        /** @var GetV3ClickstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/clickstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ClickstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
