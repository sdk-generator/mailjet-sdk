<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3NewsletterIdScheduleResponse200, NewNewsletterSchedule, PostV3NewsletterIdScheduleResponse201,
    PutV3NewsletterIdScheduleResponse200, UpdateNewsletterSchedule
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTNewsletterScheduleApi extends MailjetSDK
{
    public static function deleteByNewsletterID(
        int $newsletter_ID,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/REST/newsletter/{newsletter_ID}/schedule',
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
    ): GetV3NewsletterIdScheduleResponse200 {
        /** @var GetV3NewsletterIdScheduleResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/newsletter/{newsletter_ID}/schedule',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3NewsletterIdScheduleResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByNewsletterID(
        int $newsletter_ID,
        NewNewsletterSchedule $body,
        ?Connector $connector = null,
    ): PostV3NewsletterIdScheduleResponse201 {
        /** @var PostV3NewsletterIdScheduleResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/newsletter/{newsletter_ID}/schedule',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3NewsletterIdScheduleResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNewsletterID(
        int $newsletter_ID,
        UpdateNewsletterSchedule $body,
        ?Connector $connector = null,
    ): PutV3NewsletterIdScheduleResponse200 {
        /** @var PutV3NewsletterIdScheduleResponse200 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/REST/newsletter/{newsletter_ID}/schedule',
            path: new UriParams(['newsletter_ID' => $newsletter_ID]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => PutV3NewsletterIdScheduleResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
