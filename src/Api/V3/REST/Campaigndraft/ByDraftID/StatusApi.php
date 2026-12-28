<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Campaigndraft\ByDraftID;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Status\Get\Response200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatusApi extends MailjetSDK
{
    public static function getByDraftID(
        int $draft_ID,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/campaigndraft/{draft_ID}/status',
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
}
