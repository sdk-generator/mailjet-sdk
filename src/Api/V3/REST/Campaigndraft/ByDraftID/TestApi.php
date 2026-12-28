<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Campaigndraft\ByDraftID;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\NewCampaigndraftTest;
use \MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Test\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TestApi extends MailjetSDK
{
    public static function postByDraftID(
        int $draft_ID,
        NewCampaigndraftTest|null $body = null,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
