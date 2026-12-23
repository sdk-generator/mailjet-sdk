<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactslistIdImportlistIdResponse200, NewContactslistImportList, PostV3ContactslistIdImportlistResponse201
};
use \MailjetSDK\Path\JobIDListIDPath2b400b32;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactslistImportlistApi extends MailjetSDK
{
    public static function postByListID(
        int $list_ID,
        NewContactslistImportList $body,
        ?Connector $connector = null,
    ): PostV3ContactslistIdImportlistResponse201 {
        /** @var PostV3ContactslistIdImportlistResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactslist/{list_ID}/importlist',
            path: new UriParams(['list_ID' => $list_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactslistIdImportlistResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByListIDAndJobID(
        JobIDListIDPath2b400b32 $path,
        ?Connector $connector = null,
    ): GetV3ContactslistIdImportlistIdResponse200 {
        /** @var GetV3ContactslistIdImportlistIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslist/{list_ID}/importlist/{job_ID}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactslistIdImportlistIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
