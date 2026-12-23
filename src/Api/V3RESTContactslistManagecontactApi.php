<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{NewContactslistManageContact, PostV3ContactslistIdManagecontactResponse201};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactslistManagecontactApi extends MailjetSDK
{
    public static function postByListID(
        int $list_ID,
        NewContactslistManageContact $body,
        ?Connector $connector = null,
    ): PostV3ContactslistIdManagecontactResponse201 {
        /** @var PostV3ContactslistIdManagecontactResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactslist/{list_ID}/managecontact',
            path: new UriParams(['list_ID' => $list_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactslistIdManagecontactResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
