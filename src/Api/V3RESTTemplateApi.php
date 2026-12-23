<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3TemplateIdResponse200, GetV3TemplateResponse200, NewTemplate, PostV3TemplateResponse201,
    PutV3TemplateIdResponse200, UpdateTemplate
};
use \MailjetSDK\Query\GetV3TemplateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTTemplateApi extends MailjetSDK
{
    public static function get(
        ?GetV3TemplateQuery $query = null,
        ?Connector $connector = null,
    ): GetV3TemplateResponse200 {
        /** @var GetV3TemplateResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/template',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3TemplateResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewTemplate $body,
        ?Connector $connector = null,
    ): PostV3TemplateResponse201 {
        /** @var PostV3TemplateResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/template',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3TemplateResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByTemplateID(
        int $template_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/template/{template_ID}',
            path: new UriParams(['template_ID' => $template_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByTemplateID(
        int $template_ID,
        ?Connector $connector = null,
    ): GetV3TemplateIdResponse200 {
        /** @var GetV3TemplateIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/template/{template_ID}',
            path: new UriParams(['template_ID' => $template_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3TemplateIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByTemplateID(
        int $template_ID,
        UpdateTemplate $body,
        ?Connector $connector = null,
    ): PutV3TemplateIdResponse200 {
        /** @var PutV3TemplateIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/template/{template_ID}',
            path: new UriParams(['template_ID' => $template_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3TemplateIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
