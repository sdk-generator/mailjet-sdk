<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ListrecipientIdResponse200, GetV3ListrecipientResponse200, NewListrecipient, PostV3ListrecipientResponse201,
    PutV3ListrecipientIdResponse200, UpdateListrecipient
};
use \MailjetSDK\Query\GetV3ListrecipientQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTListrecipientApi extends MailjetSDK
{
    public static function get(
        ?GetV3ListrecipientQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ListrecipientResponse200 {
        /** @var GetV3ListrecipientResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/listrecipient',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ListrecipientResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewListrecipient $body,
        ?Connector $connector = null,
    ): PostV3ListrecipientResponse201 {
        /** @var PostV3ListrecipientResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/listrecipient',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ListrecipientResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByListrecipientID(
        int $listrecipient_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/listrecipient/{listrecipient_ID}',
            path: new UriParams(['listrecipient_ID' => $listrecipient_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByListrecipientID(
        int $listrecipient_ID,
        ?Connector $connector = null,
    ): GetV3ListrecipientIdResponse200 {
        /** @var GetV3ListrecipientIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/listrecipient/{listrecipient_ID}',
            path: new UriParams(['listrecipient_ID' => $listrecipient_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ListrecipientIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByListrecipientID(
        int $listrecipient_ID,
        UpdateListrecipient $body,
        ?Connector $connector = null,
    ): PutV3ListrecipientIdResponse200 {
        /** @var PutV3ListrecipientIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/listrecipient/{listrecipient_ID}',
            path: new UriParams(['listrecipient_ID' => $listrecipient_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3ListrecipientIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
