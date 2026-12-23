<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3CampaignstatisticsIdResponse200, GetV3CampaignstatisticsResponse200};
use \MailjetSDK\Query\GetV3CampaignstatisticsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaignstatisticsApi extends MailjetSDK
{
    public static function get(
        ?GetV3CampaignstatisticsQuery $query = null,
        ?Connector $connector = null,
    ): GetV3CampaignstatisticsResponse200 {
        /** @var GetV3CampaignstatisticsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaignstatistics',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaignstatisticsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCampaignID(
        int $campaign_ID,
        ?Connector $connector = null,
    ): GetV3CampaignstatisticsIdResponse200 {
        /** @var GetV3CampaignstatisticsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaignstatistics/{campaign_ID}',
            path: new UriParams(['campaign_ID' => $campaign_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaignstatisticsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
