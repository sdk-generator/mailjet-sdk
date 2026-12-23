<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3ContactIdGetcontactslistsResponse200;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactGetcontactslistsApi extends MailjetSDK
{
    public static function getByContactID(
        int $contact_ID,
        ?Connector $connector = null,
    ): GetV3ContactIdGetcontactslistsResponse200 {
        /** @var GetV3ContactIdGetcontactslistsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contact/{contact_ID}/getcontactslists',
            path: new UriParams(['contact_ID' => $contact_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactIdGetcontactslistsResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
