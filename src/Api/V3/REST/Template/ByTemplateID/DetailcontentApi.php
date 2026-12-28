<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Template\ByTemplateID;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\NewTemplateDetailcontent;
use \MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Detailcontent\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Detailcontent\Post\Response201;
use \MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Detailcontent\Put\Response201 as PutResponse201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DetailcontentApi extends MailjetSDK
{
    public static function getByTemplateID(
        int $template_ID,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/template/{template_ID}/detailcontent',
            path: new UriParams(['template_ID' => $template_ID]),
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

    public static function postByTemplateID(
        int $template_ID,
        NewTemplateDetailcontent $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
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
            responses: [201 => Response201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByTemplateID(
        int $template_ID,
        NewTemplateDetailcontent $body,
        ?Connector $connector = null,
    ): PutResponse201 {
        /** @var PutResponse201 $result */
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
            responses: [201 => PutResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
