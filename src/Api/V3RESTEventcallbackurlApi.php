<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3EventcallbackurlIdResponse200, GetV3EventcallbackurlResponse200, NewEventcallbackurl,
    PostV3EventcallbackurlResponse201, PutV3EventcallbackurlIdResponse200, UpdateEventcallbackurl
};
use \MailjetSDK\Query\GetV3EventcallbackurlQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTEventcallbackurlApi extends MailjetSDK
{
    public static function get(
        ?GetV3EventcallbackurlQuery $query = null,
        ?Connector $connector = null,
    ): GetV3EventcallbackurlResponse200 {
        /** @var GetV3EventcallbackurlResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/eventcallbackurl',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3EventcallbackurlResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewEventcallbackurl $body,
        ?Connector $connector = null,
    ): PostV3EventcallbackurlResponse201 {
        /** @var PostV3EventcallbackurlResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/eventcallbackurl',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3EventcallbackurlResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByUrlID(
        int $url_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/eventcallbackurl/{url_ID}',
            path: new UriParams(['url_ID' => $url_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByUrlID(
        int $url_ID,
        ?Connector $connector = null,
    ): GetV3EventcallbackurlIdResponse200 {
        /** @var GetV3EventcallbackurlIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/eventcallbackurl/{url_ID}',
            path: new UriParams(['url_ID' => $url_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3EventcallbackurlIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByUrlID(
        int $url_ID,
        UpdateEventcallbackurl $body,
        ?Connector $connector = null,
    ): PutV3EventcallbackurlIdResponse200 {
        /** @var PutV3EventcallbackurlIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/eventcallbackurl/{url_ID}',
            path: new UriParams(['url_ID' => $url_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3EventcallbackurlIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
