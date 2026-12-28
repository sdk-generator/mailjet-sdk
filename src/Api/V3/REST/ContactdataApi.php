<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\UpdateContactdata;
use \MailjetSDK\DTOs\V3\REST\Contactdata\ByContactID\Get\Response200 as GetResponse200;
use \MailjetSDK\DTOs\V3\REST\Contactdata\ByContactID\Put\Response200 as PutResponse200;
use \MailjetSDK\DTOs\V3\REST\Contactdata\Get\Response200;
use \MailjetSDK\Query\V3\REST\Contactdata\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ContactdataApi extends MailjetSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactdata',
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
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactdata/{contact_ID}',
            path: new UriParams(['contact_ID' => $contact_ID]),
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

    public static function putByContactID(
        int $contact_ID,
        UpdateContactdata $body,
        ?Connector $connector = null,
    ): PutResponse200 {
        /** @var PutResponse200 $result */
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
            responses: [200 => PutResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
