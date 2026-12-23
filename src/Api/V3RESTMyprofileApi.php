<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\UpdateMyprofile;
use \MailjetSDK\DTOs\V3\REST\Myprofile\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Myprofile\Put\Response200 as Response2002;
use \MailjetSDK\Query\GetV3MyprofileQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTMyprofileApi extends MailjetSDK
{
    public static function get(
        ?GetV3MyprofileQuery $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/myprofile',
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

    public static function put(
        UpdateMyprofile $body,
        ?Connector $connector = null,
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/myprofile',
            body: $body,
            contentType: 'application/json',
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
}
