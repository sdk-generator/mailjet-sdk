<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3CampaigndraftIdDetailcontentResponse200, NewCampaigndraftDetailcontent,
    PostV3CampaigndraftIdDetailcontentResponse201
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaigndraftDetailcontentApi extends MailjetSDK
{
    public static function getByDraftID(
        int $draft_ID,
        ?Connector $connector = null,
    ): GetV3CampaigndraftIdDetailcontentResponse200 {
        /** @var GetV3CampaigndraftIdDetailcontentResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigndraft/{draft_ID}/detailcontent',
            path: new UriParams(['draft_ID' => $draft_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaigndraftIdDetailcontentResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByDraftID(
        int $draft_ID,
        NewCampaigndraftDetailcontent $body,
        ?Connector $connector = null,
    ): PostV3CampaigndraftIdDetailcontentResponse201 {
        /** @var PostV3CampaigndraftIdDetailcontentResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/campaigndraft/{draft_ID}/detailcontent',
            path: new UriParams(['draft_ID' => $draft_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3CampaigndraftIdDetailcontentResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
