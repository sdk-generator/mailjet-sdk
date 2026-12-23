<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactdataIdResponse200, GetV3ContactdataResponse200, PutV3ContactdataIdResponse200, UpdateContactdata
};
use \MailjetSDK\Query\GetV3ContactdataQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactdataApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactdataQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ContactdataResponse200 {
        /** @var GetV3ContactdataResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactdata',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactdataResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByContactID(
        int $contact_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/contactdata/{contact_ID}',
            path: new UriParams(['contact_ID' => $contact_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByContactID(
        int $contact_ID,
        ?Connector $connector = null,
    ): GetV3ContactdataIdResponse200 {
        /** @var GetV3ContactdataIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactdata/{contact_ID}',
            path: new UriParams(['contact_ID' => $contact_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactdataIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByContactID(
        int $contact_ID,
        UpdateContactdata $body,
        ?Connector $connector = null,
    ): PutV3ContactdataIdResponse200 {
        /** @var PutV3ContactdataIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/contactdata/{contact_ID}',
            path: new UriParams(['contact_ID' => $contact_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3ContactdataIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
