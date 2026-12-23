<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3CampaignoverviewIdResponse200, GetV3CampaignoverviewResponse200};
use \MailjetSDK\Query\GetV3CampaignoverviewQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaignoverviewApi extends MailjetSDK
{
    public static function get(
        ?GetV3CampaignoverviewQuery $query = null,
        ?Connector $connector = null,
    ): GetV3CampaignoverviewResponse200 {
        /** @var GetV3CampaignoverviewResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaignoverview',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaignoverviewResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByID(
        string $ID,
        ?Connector $connector = null,
    ): GetV3CampaignoverviewIdResponse200 {
        /** @var GetV3CampaignoverviewIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaignoverview/{ID}',
            path: new UriParams(['ID' => $ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaignoverviewIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
