<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3SenderIdResponse200, GetV3SenderResponse200, NewSender, PostV3SenderResponse201, PutV3SenderIdResponse200,
    UpdateSender
};
use \MailjetSDK\Query\GetV3SenderQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTSenderApi extends MailjetSDK
{
    public static function get(
        ?GetV3SenderQuery $query = null,
        ?Connector $connector = null,
    ): GetV3SenderResponse200 {
        /** @var GetV3SenderResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/sender',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3SenderResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewSender $body,
        ?Connector $connector = null,
    ): PostV3SenderResponse201 {
        /** @var PostV3SenderResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/sender',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3SenderResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySenderID(
        int $sender_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/sender/{sender_ID}',
            path: new UriParams(['sender_ID' => $sender_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getBySenderID(
        int $sender_ID,
        ?Connector $connector = null,
    ): GetV3SenderIdResponse200 {
        /** @var GetV3SenderIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/sender/{sender_ID}',
            path: new UriParams(['sender_ID' => $sender_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3SenderIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySenderID(
        int $sender_ID,
        UpdateSender $body,
        ?Connector $connector = null,
    ): PutV3SenderIdResponse200 {
        /** @var PutV3SenderIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/sender/{sender_ID}',
            path: new UriParams(['sender_ID' => $sender_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3SenderIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
