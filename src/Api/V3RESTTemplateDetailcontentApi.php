<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3TemplateIdDetailcontentResponse200, NewTemplateDetailcontent, PostV3TemplateIdDetailcontentResponse201,
    PutV3TemplateIdDetailcontentResponse201
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTTemplateDetailcontentApi extends MailjetSDK
{
    public static function getByTemplateID(
        int $template_ID,
        ?Connector $connector = null,
    ): GetV3TemplateIdDetailcontentResponse200 {
        /** @var GetV3TemplateIdDetailcontentResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/template/{template_ID}/detailcontent',
            path: new UriParams(['template_ID' => $template_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3TemplateIdDetailcontentResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByTemplateID(
        int $template_ID,
        NewTemplateDetailcontent $body,
        ?Connector $connector = null,
    ): PostV3TemplateIdDetailcontentResponse201 {
        /** @var PostV3TemplateIdDetailcontentResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/template/{template_ID}/detailcontent',
            path: new UriParams(['template_ID' => $template_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3TemplateIdDetailcontentResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByTemplateID(
        int $template_ID,
        NewTemplateDetailcontent $body,
        ?Connector $connector = null,
    ): PutV3TemplateIdDetailcontentResponse201 {
        /** @var PutV3TemplateIdDetailcontentResponse201 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/template/{template_ID}/detailcontent',
            path: new UriParams(['template_ID' => $template_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PutV3TemplateIdDetailcontentResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
