<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Contact\ByContactID;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\NewContactManagecontactslists;
use \MailjetSDK\DTOs\V3\REST\Contact\ByContactID\Managecontactslists\Post\Response201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ManagecontactslistsApi extends MailjetSDK
{
    public static function postByContactID(
        int $contact_ID,
        NewContactManagecontactslists $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contact/{contact_ID}/managecontactslists',
            path: new UriParams(['contact_ID' => $contact_ID]),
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
