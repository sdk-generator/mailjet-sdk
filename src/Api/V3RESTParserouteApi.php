<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ParserouteIdResponse200, GetV3ParserouteResponse200, NewParseroute, PostV3ParserouteResponse201,
    PutV3ParserouteIdResponse200, UpdateParseroute
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTParserouteApi extends MailjetSDK
{
    public static function get(
        ?Connector $connector = null,
    ): GetV3ParserouteResponse200 {
        /** @var GetV3ParserouteResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/parseroute',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ParserouteResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewParseroute $body,
        ?Connector $connector = null,
    ): PostV3ParserouteResponse201 {
        /** @var PostV3ParserouteResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/parseroute',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ParserouteResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByParserouteID(
        int $parseroute_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/parseroute/{parseroute_ID}',
            path: new UriParams(['parseroute_ID' => $parseroute_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByParserouteID(
        int $parseroute_ID,
        ?Connector $connector = null,
    ): GetV3ParserouteIdResponse200 {
        /** @var GetV3ParserouteIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/parseroute/{parseroute_ID}',
            path: new UriParams(['parseroute_ID' => $parseroute_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ParserouteIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByParserouteID(
        int $parseroute_ID,
        UpdateParseroute $body,
        ?Connector $connector = null,
    ): PutV3ParserouteIdResponse200 {
        /** @var PutV3ParserouteIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/parseroute/{parseroute_ID}',
            path: new UriParams(['parseroute_ID' => $parseroute_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3ParserouteIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
