<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3StatisticsLinkClickResponse200;
use \MailjetSDK\Query\GetV3StatisticsLinkClickQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTStatisticsLinkClickApi extends MailjetSDK
{
    public static function get(
        GetV3StatisticsLinkClickQuery $query,
        ?Connector $connector = null,
    ): GetV3StatisticsLinkClickResponse200 {
        /** @var GetV3StatisticsLinkClickResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/statistics/link-click',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3StatisticsLinkClickResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
