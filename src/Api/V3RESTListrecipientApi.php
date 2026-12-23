<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\{NewListrecipient, UpdateListrecipient};
use \MailjetSDK\DTOs\V3\REST\Listrecipient\ByListrecipientID\Get\Response200 as Response2002;
use \MailjetSDK\DTOs\V3\REST\Listrecipient\ByListrecipientID\Put\Response200 as Response2003;
use \MailjetSDK\DTOs\V3\REST\Listrecipient\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Listrecipient\Post\Response201;
use \MailjetSDK\Query\GetV3ListrecipientQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTListrecipientApi extends MailjetSDK
{
    public static function get(
        ?GetV3ListrecipientQuery $query = null,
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
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/listrecipient/{listrecipient_ID}',
            path: new UriParams(['listrecipient_ID' => $listrecipient_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => Response2002::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByListrecipientID(
        int $listrecipient_ID,
        UpdateListrecipient $body,
        ?Connector $connector = null,
    ): Response2003 {
        /** @var Response2003 $result */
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
            responses: [200 => Response2003::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
