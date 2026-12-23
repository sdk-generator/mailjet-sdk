<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\{NewContactmetadata, UpdateContactmetadata};
use \MailjetSDK\DTOs\V3\REST\Contactmetadata\ByContactmetadataID\Get\Response200 as Response2002;
use \MailjetSDK\DTOs\V3\REST\Contactmetadata\ByContactmetadataID\Put\Response200 as Response2003;
use \MailjetSDK\DTOs\V3\REST\Contactmetadata\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Contactmetadata\Post\Response201;
use \MailjetSDK\Query\GetV3ContactmetadataQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactmetadataApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactmetadataQuery $query = null,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactmetadata',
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
        NewContactmetadata $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactmetadata',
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

    public static function deleteByContactmetadataID(
        int $contactmetadata_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/contactmetadata/{contactmetadata_ID}',
            path: new UriParams(['contactmetadata_ID' => $contactmetadata_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByContactmetadataID(
        int $contactmetadata_ID,
        ?Connector $connector = null,
    ): Response2002 {
        /** @var Response2002 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactmetadata/{contactmetadata_ID}',
            path: new UriParams(['contactmetadata_ID' => $contactmetadata_ID]),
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

    public static function putByContactmetadataID(
        int $contactmetadata_ID,
        UpdateContactmetadata $body,
        ?Connector $connector = null,
    ): Response2003 {
        /** @var Response2003 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/contactmetadata/{contactmetadata_ID}',
            path: new UriParams(['contactmetadata_ID' => $contactmetadata_ID]),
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
