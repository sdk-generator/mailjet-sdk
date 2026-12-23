<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3MetasenderIdResponse200, GetV3MetasenderResponse200, NewMetasender, PostV3MetasenderResponse201,
    PutV3MetasenderIdResponse200, UpdateMetasender
};
use \MailjetSDK\Query\GetV3MetasenderQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTMetasenderApi extends MailjetSDK
{
    public static function get(
        ?GetV3MetasenderQuery $query = null,
        ?Connector $connector = null,
    ): GetV3MetasenderResponse200 {
        /** @var GetV3MetasenderResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/metasender',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3MetasenderResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewMetasender $body,
        ?Connector $connector = null,
    ): PostV3MetasenderResponse201 {
        /** @var PostV3MetasenderResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/metasender',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3MetasenderResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMetasenderID(
        int $metasender_ID,
        ?Connector $connector = null,
    ): GetV3MetasenderIdResponse200 {
        /** @var GetV3MetasenderIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/metasender/{metasender_ID}',
            path: new UriParams(['metasender_ID' => $metasender_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3MetasenderIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByMetasenderID(
        int $metasender_ID,
        UpdateMetasender $body,
        ?Connector $connector = null,
    ): PutV3MetasenderIdResponse200 {
        /** @var PutV3MetasenderIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/metasender/{metasender_ID}',
            path: new UriParams(['metasender_ID' => $metasender_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3MetasenderIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
