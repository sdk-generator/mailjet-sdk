<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{NewContactManagecontactslists, PostV3ContactIdManagecontactslistsResponse201};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactManagecontactslistsApi extends MailjetSDK
{
    public static function postByContactID(
        int $contact_ID,
        NewContactManagecontactslists $body,
        ?Connector $connector = null,
    ): PostV3ContactIdManagecontactslistsResponse201 {
        /** @var PostV3ContactIdManagecontactslistsResponse201 $result */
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
            responses: [201 => PostV3ContactIdManagecontactslistsResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
