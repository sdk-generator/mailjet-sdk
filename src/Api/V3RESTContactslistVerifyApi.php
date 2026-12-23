<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactslistIdVerifyIdResponse200, NewContactslistVerify, PostV3ContactslistIdVerifyResponse201
};
use \MailjetSDK\Path\JobIDListIDPathd6b81bf3;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactslistVerifyApi extends MailjetSDK
{
    public static function postByListID(
        int $list_ID,
        NewContactslistVerify $body,
        ?Connector $connector = null,
    ): PostV3ContactslistIdVerifyResponse201 {
        /** @var PostV3ContactslistIdVerifyResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactslist/{list_ID}/verify',
            path: new UriParams(['list_ID' => $list_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactslistIdVerifyResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByListIDAndJobID(
        JobIDListIDPathd6b81bf3 $path,
        ?Connector $connector = null,
    ): GetV3ContactslistIdVerifyIdResponse200 {
        /** @var GetV3ContactslistIdVerifyIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslist/{list_ID}/verify/{job_ID}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactslistIdVerifyIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
