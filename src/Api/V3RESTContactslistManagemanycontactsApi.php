<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactslistIdManagemanycontactsIdResponse200, NewContactslistManageManyContacts,
    PostV3ContactslistIdManagemanycontactsResponse201
};
use \MailjetSDK\Path\JobIDListIDPath1670d46e;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactslistManagemanycontactsApi extends MailjetSDK
{
    public static function postByListID(
        int $list_ID,
        NewContactslistManageManyContacts $body,
        ?Connector $connector = null,
    ): PostV3ContactslistIdManagemanycontactsResponse201 {
        /** @var PostV3ContactslistIdManagemanycontactsResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactslist/{list_ID}/managemanycontacts',
            path: new UriParams(['list_ID' => $list_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactslistIdManagemanycontactsResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByListIDAndJobID(
        JobIDListIDPath1670d46e $path,
        ?Connector $connector = null,
    ): GetV3ContactslistIdManagemanycontactsIdResponse200 {
        /** @var GetV3ContactslistIdManagemanycontactsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslist/{list_ID}/managemanycontacts/{job_ID}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactslistIdManagemanycontactsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
