<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{
    GetV3ContactManagemanycontactsIdResponse200, NewContactManagemanycontacts,
    PostV3ContactManagemanycontactsResponse201
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactManagemanycontactsApi extends MailjetSDK
{
    public static function post(
        NewContactManagemanycontacts $body,
        ?Connector $connector = null,
    ): PostV3ContactManagemanycontactsResponse201 {
        /** @var PostV3ContactManagemanycontactsResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contact/managemanycontacts',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3ContactManagemanycontactsResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByJobID(
        int $job_ID,
        ?Connector $connector = null,
    ): GetV3ContactManagemanycontactsIdResponse200 {
        /** @var GetV3ContactManagemanycontactsIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contact/managemanycontacts/{job_ID}',
            path: new UriParams(['job_ID' => $job_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactManagemanycontactsIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
