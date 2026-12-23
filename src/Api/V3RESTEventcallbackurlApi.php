<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\{NewEventcallbackurl, UpdateEventcallbackurl};
use \MailjetSDK\DTOs\V3\REST\Eventcallbackurl\ByUrlID\Get\Response200 as Response2002;
use \MailjetSDK\DTOs\V3\REST\Eventcallbackurl\ByUrlID\Put\Response200 as Response2003;
use \MailjetSDK\DTOs\V3\REST\Eventcallbackurl\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Eventcallbackurl\Post\Response201;
use \MailjetSDK\Query\GetV3EventcallbackurlQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTEventcallbackurlApi extends MailjetSDK
{
    public static function get(
        ?GetV3EventcallbackurlQuery $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/eventcallbackurl',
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
        NewEventcallbackurl $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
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
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/eventcallbackurl/{url_ID}',
            path: new UriParams(['url_ID' => $url_ID]),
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

    public static function putByUrlID(
        int $url_ID,
        UpdateEventcallbackurl $body,
        ?Connector $connector = null,
    ): Response2003 {
        /** @var Response2003 $result */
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
            responses: [200 => Response2003::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
