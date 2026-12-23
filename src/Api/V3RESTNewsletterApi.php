<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3NewsletterIdResponse200, GetV3NewsletterResponse200, NewNewsletter, PostV3NewsletterResponse201,
    PutV3NewsletterIdResponse200, UpdateNewsletter
};
use \MailjetSDK\Query\GetV3NewsletterQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTNewsletterApi extends MailjetSDK
{
    public static function get(
        ?GetV3NewsletterQuery $query = null,
        ?Connector $connector = null,
    ): GetV3NewsletterResponse200 {
        /** @var GetV3NewsletterResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/newsletter',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3NewsletterResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        NewNewsletter $body,
        ?Connector $connector = null,
    ): PostV3NewsletterResponse201 {
        /** @var PostV3NewsletterResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/newsletter',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3NewsletterResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByNewsletterID(
        int $newsletter_ID,
        ?Connector $connector = null,
    ): GetV3NewsletterIdResponse200 {
        /** @var GetV3NewsletterIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/newsletter/{newsletter_ID}',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3NewsletterIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNewsletterID(
        int $newsletter_ID,
        UpdateNewsletter $body,
        ?Connector $connector = null,
    ): PutV3NewsletterIdResponse200 {
        /** @var PutV3NewsletterIdResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/newsletter/{newsletter_ID}',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3NewsletterIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
