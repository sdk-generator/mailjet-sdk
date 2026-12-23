<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ApikeyIdResponse200, GetV3ApikeyResponse200, NewApikey, PostV3ApikeyResponse201, PutV3ApikeyIdResponse200,
    UpdateApikey
};
use \MailjetSDK\Query\GetV3ApikeyQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTApikeyApi extends MailjetSDK
{
    public static function get(
        ?GetV3ApikeyQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ApikeyResponse200 {
        /** @var GetV3ApikeyResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/apikey',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ApikeyResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewApikey $body,
        ?Connector $connector = null,
    ): PostV3ApikeyResponse201 {
        /** @var PostV3ApikeyResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/apikey',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ApikeyResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByApikeyID(
        int $apikey_ID,
        ?Connector $connector = null,
    ): GetV3ApikeyIdResponse200 {
        /** @var GetV3ApikeyIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/apikey/{apikey_ID}',
            path: new UriParams(['apikey_ID' => $apikey_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ApikeyIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByApikeyID(
        int $apikey_ID,
        UpdateApikey $body,
        ?Connector $connector = null,
    ): PutV3ApikeyIdResponse200 {
        /** @var PutV3ApikeyIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/apikey/{apikey_ID}',
            path: new UriParams(['apikey_ID' => $apikey_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3ApikeyIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
