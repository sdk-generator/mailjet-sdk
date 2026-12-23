<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3CsvimportIdResponse200, NewCsvimport, PostV3CsvimportResponse201, PutV3CsvimportIdResponse200, UpdateCsvimport
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTCsvimportApi extends MailjetSDK
{
    public static function post(
        NewCsvimport $body,
        ?Connector $connector = null,
    ): PostV3CsvimportResponse201 {
        /** @var PostV3CsvimportResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/csvimport',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3CsvimportResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByImportjobID(
        int $importjob_ID,
        ?Connector $connector = null,
    ): GetV3CsvimportIdResponse200 {
        /** @var GetV3CsvimportIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/csvimport/{importjob_ID}',
            path: new UriParams(['importjob_ID' => $importjob_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3CsvimportIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByImportjobID(
        int $importjob_ID,
        UpdateCsvimport $body,
        ?Connector $connector = null,
    ): PutV3CsvimportIdResponse200 {
        /** @var PutV3CsvimportIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/csvimport/{importjob_ID}',
            path: new UriParams(['importjob_ID' => $importjob_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3CsvimportIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
