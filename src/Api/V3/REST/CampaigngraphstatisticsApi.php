<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\V3\REST\Campaigngraphstatistics\ByCampaignID\Get\Response200 as GetResponse200;
use \MailjetSDK\DTOs\V3\REST\Campaigngraphstatistics\Get\Response200;
use \MailjetSDK\Query\V3\REST\Campaigngraphstatistics\Get;
use \MailjetSDK\Query\V3\REST\Campaigngraphstatistics\ByCampaignID\Get as ByCampaignIDGet;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CampaigngraphstatisticsApi extends MailjetSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigngraphstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCampaignID(
        int $campaign_ID,
        ?ByCampaignIDGet $query = null,
        ?Connector $connector = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigngraphstatistics/{campaign_ID}',
            path: new UriParams(['campaign_ID' => $campaign_ID]),
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
