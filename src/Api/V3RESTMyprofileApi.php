<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3MyprofileResponse200, PutV3MyprofileResponse200, UpdateMyprofile};
use \MailjetSDK\Query\GetV3MyprofileQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTMyprofileApi extends MailjetSDK
{
    public static function get(
        ?GetV3MyprofileQuery $query = null,
        ?Connector $connector = null,
    ): GetV3MyprofileResponse200 {
        /** @var GetV3MyprofileResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/myprofile',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3MyprofileResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        UpdateMyprofile $body,
        ?Connector $connector = null,
    ): PutV3MyprofileResponse200 {
        /** @var PutV3MyprofileResponse200 $result */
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
            responses: [200 => PutV3MyprofileResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
