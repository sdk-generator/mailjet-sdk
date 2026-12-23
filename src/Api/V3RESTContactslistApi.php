<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactslistIdResponse200, GetV3ContactslistResponse200, NewContactslist, PostV3ContactslistResponse201,
    PutV3ContactslistIdResponse200, UpdateContactslist
};
use \MailjetSDK\Query\GetV3ContactslistQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactslistApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactslistQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ContactslistResponse200 {
        /** @var GetV3ContactslistResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslist',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactslistResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewContactslist $body,
        ?Connector $connector = null,
    ): PostV3ContactslistResponse201 {
        /** @var PostV3ContactslistResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactslist',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactslistResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByListID(
        int $list_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/contactslist/{list_ID}',
            path: new UriParams(['list_ID' => $list_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByListID(
        int $list_ID,
        ?Connector $connector = null,
    ): GetV3ContactslistIdResponse200 {
        /** @var GetV3ContactslistIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslist/{list_ID}',
            path: new UriParams(['list_ID' => $list_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactslistIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByListID(
        int $list_ID,
        UpdateContactslist $body,
        ?Connector $connector = null,
    ): PutV3ContactslistIdResponse200 {
        /** @var PutV3ContactslistIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/contactslist/{list_ID}',
            path: new UriParams(['list_ID' => $list_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3ContactslistIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
