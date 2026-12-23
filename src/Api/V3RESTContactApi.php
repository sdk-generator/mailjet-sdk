<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactIdResponse200, GetV3ContactResponse200, NewContact, PostV3ContactResponse201, PutV3ContactIdResponse200,
    UpdateContact
};
use \MailjetSDK\Query\GetV3ContactQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ContactResponse200 {
        /** @var GetV3ContactResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contact',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewContact $body,
        ?Connector $connector = null,
    ): PostV3ContactResponse201 {
        /** @var PostV3ContactResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contact',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByContactID(
        int $contact_ID,
        ?Connector $connector = null,
    ): GetV3ContactIdResponse200 {
        /** @var GetV3ContactIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contact/{contact_ID}',
            path: new UriParams(['contact_ID' => $contact_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByContactID(
        int $contact_ID,
        UpdateContact $body,
        ?Connector $connector = null,
    ): PutV3ContactIdResponse200 {
        /** @var PutV3ContactIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/contact/{contact_ID}',
            path: new UriParams(['contact_ID' => $contact_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3ContactIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
