<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactfilterIdResponse200, GetV3ContactfilterResponse200, NewContactfilter, PostV3ContactfilterResponse201,
    PutV3ContactfilterIdResponse200, UpdateContactfilter
};
use \MailjetSDK\Query\GetV3ContactfilterQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactfilterApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactfilterQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ContactfilterResponse200 {
        /** @var GetV3ContactfilterResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactfilter',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactfilterResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewContactfilter $body,
        ?Connector $connector = null,
    ): PostV3ContactfilterResponse201 {
        /** @var PostV3ContactfilterResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactfilter',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactfilterResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByContactfilterID(
        int $contactfilter_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/contactfilter/{contactfilter_ID}',
            path: new UriParams(['contactfilter_ID' => $contactfilter_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByContactfilterID(
        int $contactfilter_ID,
        ?Connector $connector = null,
    ): GetV3ContactfilterIdResponse200 {
        /** @var GetV3ContactfilterIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactfilter/{contactfilter_ID}',
            path: new UriParams(['contactfilter_ID' => $contactfilter_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactfilterIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByContactfilterID(
        int $contactfilter_ID,
        UpdateContactfilter $body,
        ?Connector $connector = null,
    ): PutV3ContactfilterIdResponse200 {
        /** @var PutV3ContactfilterIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/contactfilter/{contactfilter_ID}',
            path: new UriParams(['contactfilter_ID' => $contactfilter_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3ContactfilterIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
