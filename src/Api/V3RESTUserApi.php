<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3UserResponse200, PutV3UserResponse200, UpdateUser};
use \MailjetSDK\Query\GetV3UserQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTUserApi extends MailjetSDK
{
    public static function get(
        ?GetV3UserQuery $query = null,
        ?Connector $connector = null,
    ): GetV3UserResponse200 {
        /** @var GetV3UserResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/user',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3UserResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        UpdateUser $body,
        ?Connector $connector = null,
    ): PutV3UserResponse200 {
        /** @var PutV3UserResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/user',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3UserResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
