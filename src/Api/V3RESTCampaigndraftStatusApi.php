<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3CampaigndraftIdStatusResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCampaigndraftStatusApi extends MailjetSDK
{
    public static function getByDraftID(
        int $draft_ID,
        ?Connector $connector = null,
    ): GetV3CampaigndraftIdStatusResponse200 {
        /** @var GetV3CampaigndraftIdStatusResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigndraft/{draft_ID}/status',
            path: new UriParams(['draft_ID' => $draft_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CampaigndraftIdStatusResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
