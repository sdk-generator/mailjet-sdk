<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3CampaigndraftIdResponse200, GetV3CampaigndraftResponse200, NewCampaigndraft, PostV3CampaigndraftResponse201,
    PutV3CampaigndraftIdResponse200, UpdateCampaigndraft
};
use \MailjetSDK\Query\GetV3CampaigndraftQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaigndraftApi extends MailjetSDK
{
    public static function get(
        ?GetV3CampaigndraftQuery $query = null,
        ?Connector $connector = null,
    ): GetV3CampaigndraftResponse200 {
        /** @var GetV3CampaigndraftResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigndraft',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaigndraftResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewCampaigndraft $body,
        ?Connector $connector = null,
    ): PostV3CampaigndraftResponse201 {
        /** @var PostV3CampaigndraftResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/campaigndraft',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3CampaigndraftResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByDraftID(
        int $draft_ID,
        ?Connector $connector = null,
    ): GetV3CampaigndraftIdResponse200 {
        /** @var GetV3CampaigndraftIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigndraft/{draft_ID}',
            path: new UriParams(['draft_ID' => $draft_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaigndraftIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByDraftID(
        int $draft_ID,
        UpdateCampaigndraft $body,
        ?Connector $connector = null,
    ): PutV3CampaigndraftIdResponse200 {
        /** @var PutV3CampaigndraftIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/campaigndraft/{draft_ID}',
            path: new UriParams(['draft_ID' => $draft_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3CampaigndraftIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
