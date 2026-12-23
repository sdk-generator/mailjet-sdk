<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3OpeninformationIdResponse200, GetV3OpeninformationResponse200};
use \MailjetSDK\Query\GetV3OpeninformationQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTOpeninformationApi extends MailjetSDK
{
    public static function get(
        ?GetV3OpeninformationQuery $query = null,
        ?Connector $connector = null,
    ): GetV3OpeninformationResponse200 {
        /** @var GetV3OpeninformationResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/openinformation',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3OpeninformationResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMessageID(
        int $message_ID,
        ?Connector $connector = null,
    ): GetV3OpeninformationIdResponse200 {
        /** @var GetV3OpeninformationIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/openinformation/{message_ID}',
            path: new UriParams(['message_ID' => $message_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3OpeninformationIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
