<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Campaigndraft\ByDraftID;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\{NewCampaigndraftSchedule, UpdateCampaigndraftSchedule};
use \MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Schedule\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Schedule\Post\Response201;
use \MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Schedule\Put\Response200 as PutResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ScheduleApi extends MailjetSDK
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
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigndraft/{draft_ID}/schedule',
            path: new UriParams(['draft_ID' => $draft_ID]),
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

    public static function postByDraftID(
        int $draft_ID,
        NewCampaigndraftSchedule $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByDraftID(
        int $draft_ID,
        UpdateCampaigndraftSchedule $body,
        ?Connector $connector = null,
    ): PutResponse200 {
        /** @var PutResponse200 $result */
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
            responses: [200 => PutResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
