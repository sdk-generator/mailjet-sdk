<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\PostV3CampaigndraftIdSendResponse201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaigndraftSendApi extends MailjetSDK
{
    public static function postByDraftID(
        int $draft_ID,
        ?Connector $connector = null,
    ): PostV3CampaigndraftIdSendResponse201 {
        /** @var PostV3CampaigndraftIdSendResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/campaigndraft/{draft_ID}/send',
            path: new UriParams(['draft_ID' => $draft_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3CampaigndraftIdSendResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
