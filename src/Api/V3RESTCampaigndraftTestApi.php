<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{NewCampaigndraftTest, PostV3CampaigndraftIdTestResponse201};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaigndraftTestApi extends MailjetSDK
{
    public static function postByDraftID(
        int $draft_ID,
        NewCampaigndraftTest|null $body = null,
        ?Connector $connector = null,
    ): PostV3CampaigndraftIdTestResponse201 {
        /** @var PostV3CampaigndraftIdTestResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/campaigndraft/{draft_ID}/test',
            path: new UriParams(['draft_ID' => $draft_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3CampaigndraftIdTestResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
