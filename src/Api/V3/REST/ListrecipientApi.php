<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\{NewListrecipient, UpdateListrecipient};
use \MailjetSDK\DTOs\V3\REST\Listrecipient\ByListrecipientID\Get\Response200 as GetResponse200;
use \MailjetSDK\DTOs\V3\REST\Listrecipient\ByListrecipientID\Put\Response200 as PutResponse200;
use \MailjetSDK\DTOs\V3\REST\Listrecipient\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Listrecipient\Post\Response201;
use \MailjetSDK\Query\V3\REST\Listrecipient\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ListrecipientApi extends MailjetSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/listrecipient',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewListrecipient $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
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
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/listrecipient/{listrecipient_ID}',
            path: new UriParams(['listrecipient_ID' => $listrecipient_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByListrecipientID(
        int $listrecipient_ID,
        UpdateListrecipient $body,
        ?Connector $connector = null,
    ): PutResponse200 {
        /** @var PutResponse200 $result */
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
            responses: [200 => PutResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
