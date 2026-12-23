<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3NewsletterIdDetailcontentResponse200, NewNewsletterDetailcontent, PostV3NewsletterIdDetailcontentResponse201,
    PutV3NewsletterIdDetailcontentResponse200, UpdateNewsletterDetailcontent
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTNewsletterDetailcontentApi extends MailjetSDK
{
    public static function deleteByNewsletterID(
        int $newsletter_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/newsletter/{newsletter_ID}/detailcontent',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [204 => null, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        );
    }

    public static function getByNewsletterID(
        int $newsletter_ID,
        ?Connector $connector = null,
    ): GetV3NewsletterIdDetailcontentResponse200 {
        /** @var GetV3NewsletterIdDetailcontentResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/newsletter/{newsletter_ID}/detailcontent',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3NewsletterIdDetailcontentResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByNewsletterID(
        int $newsletter_ID,
        NewNewsletterDetailcontent $body,
        ?Connector $connector = null,
    ): PostV3NewsletterIdDetailcontentResponse201 {
        /** @var PostV3NewsletterIdDetailcontentResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/newsletter/{newsletter_ID}/detailcontent',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3NewsletterIdDetailcontentResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNewsletterID(
        int $newsletter_ID,
        UpdateNewsletterDetailcontent $body,
        ?Connector $connector = null,
    ): PutV3NewsletterIdDetailcontentResponse200 {
        /** @var PutV3NewsletterIdDetailcontentResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/newsletter/{newsletter_ID}/detailcontent',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3NewsletterIdDetailcontentResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
