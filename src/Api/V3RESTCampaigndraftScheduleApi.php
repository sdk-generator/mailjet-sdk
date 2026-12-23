<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3CampaigndraftIdScheduleResponse200, NewCampaigndraftSchedule, PostV3CampaigndraftIdScheduleResponse201,
    PutV3CampaigndraftIdScheduleResponse200, UpdateCampaigndraftSchedule
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaigndraftScheduleApi extends MailjetSDK
{
    public static function deleteByDraftID(
        int $draft_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/campaigndraft/{draft_ID}/schedule',
            path: new UriParams(['draft_ID' => $draft_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByDraftID(
        int $draft_ID,
        ?Connector $connector = null,
    ): GetV3CampaigndraftIdScheduleResponse200 {
        /** @var GetV3CampaigndraftIdScheduleResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigndraft/{draft_ID}/schedule',
            path: new UriParams(['draft_ID' => $draft_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaigndraftIdScheduleResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByDraftID(
        int $draft_ID,
        NewCampaigndraftSchedule $body,
        ?Connector $connector = null,
    ): PostV3CampaigndraftIdScheduleResponse201 {
        /** @var PostV3CampaigndraftIdScheduleResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/campaigndraft/{draft_ID}/schedule',
            path: new UriParams(['draft_ID' => $draft_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3CampaigndraftIdScheduleResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByDraftID(
        int $draft_ID,
        UpdateCampaigndraftSchedule $body,
        ?Connector $connector = null,
    ): PutV3CampaigndraftIdScheduleResponse200 {
        /** @var PutV3CampaigndraftIdScheduleResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/campaigndraft/{draft_ID}/schedule',
            path: new UriParams(['draft_ID' => $draft_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3CampaigndraftIdScheduleResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
