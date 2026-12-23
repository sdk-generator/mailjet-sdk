<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3CampaignIdResponse200, GetV3CampaignResponse200, PutV3CampaignIdResponse200, UpdateCampaign};
use \MailjetSDK\Query\GetV3CampaignQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaignApi extends MailjetSDK
{
    public static function get(
        ?GetV3CampaignQuery $query = null,
        ?Connector $connector = null,
    ): GetV3CampaignResponse200 {
        /** @var GetV3CampaignResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaign',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaignResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCampaignID(
        int $campaign_ID,
        ?Connector $connector = null,
    ): GetV3CampaignIdResponse200 {
        /** @var GetV3CampaignIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaign/{campaign_ID}',
            path: new UriParams(['campaign_ID' => $campaign_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaignIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCampaignID(
        int $campaign_ID,
        UpdateCampaign $body,
        ?Connector $connector = null,
    ): PutV3CampaignIdResponse200 {
        /** @var PutV3CampaignIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/campaign/{campaign_ID}',
            path: new UriParams(['campaign_ID' => $campaign_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3CampaignIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
