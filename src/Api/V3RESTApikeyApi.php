<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\{NewApikey, UpdateApikey};
use \MailjetSDK\DTOs\V3\REST\Apikey\ByApikeyID\Get\Response200 as Response2002;
use \MailjetSDK\DTOs\V3\REST\Apikey\ByApikeyID\Put\Response200 as Response2003;
use \MailjetSDK\DTOs\V3\REST\Apikey\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Apikey\Post\Response201;
use \MailjetSDK\Query\GetV3ApikeyQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTApikeyApi extends MailjetSDK
{
    public static function get(
        ?GetV3ApikeyQuery $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/apikey',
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
        NewApikey $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByApikeyID(
        int $apikey_ID,
        ?Connector $connector = null,
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/apikey/{apikey_ID}',
            path: new UriParams(['apikey_ID' => $apikey_ID]),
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

    public static function putByApikeyID(
        int $apikey_ID,
        UpdateApikey $body,
        ?Connector $connector = null,
    ): Response2003 {
        /** @var Response2003 $result */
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
            responses: [200 => Response2003::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
