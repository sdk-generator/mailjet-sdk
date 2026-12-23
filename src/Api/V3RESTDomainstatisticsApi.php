<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3DomainstatisticsResponse200;
use \MailjetSDK\Query\GetV3DomainstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTDomainstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3DomainstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3DomainstatisticsResponse200 {
        /** @var GetV3DomainstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/domainstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3DomainstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
