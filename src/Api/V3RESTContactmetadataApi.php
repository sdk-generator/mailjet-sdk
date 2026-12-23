<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactmetadataIdResponse200, GetV3ContactmetadataResponse200, NewContactmetadata,
    PostV3ContactmetadataResponse201, PutV3ContactmetadataIdResponse200, UpdateContactmetadata
};
use \MailjetSDK\Query\GetV3ContactmetadataQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactmetadataApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactmetadataQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ContactmetadataResponse200 {
        /** @var GetV3ContactmetadataResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactmetadata',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactmetadataResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewContactmetadata $body,
        ?Connector $connector = null,
    ): PostV3ContactmetadataResponse201 {
        /** @var PostV3ContactmetadataResponse201 $result */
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
            responses: [201 => PostV3ContactmetadataResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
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
    ): GetV3ContactmetadataIdResponse200 {
        /** @var GetV3ContactmetadataIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactmetadata/{contactmetadata_ID}',
            path: new UriParams(['contactmetadata_ID' => $contactmetadata_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactmetadataIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByContactmetadataID(
        int $contactmetadata_ID,
        UpdateContactmetadata $body,
        ?Connector $connector = null,
    ): PutV3ContactmetadataIdResponse200 {
        /** @var PutV3ContactmetadataIdResponse200 $result */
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
            responses: [200 => PutV3ContactmetadataIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
