<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3ContactstatisticsIdResponse200, GetV3ContactstatisticsResponse200};
use \MailjetSDK\Query\GetV3ContactstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ContactstatisticsResponse200 {
        /** @var GetV3ContactstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByContactID(
        int $contact_ID,
        ?Connector $connector = null,
    ): GetV3ContactstatisticsIdResponse200 {
        /** @var GetV3ContactstatisticsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactstatistics/{contact_ID}',
            path: new UriParams(['contact_ID' => $contact_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactstatisticsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
