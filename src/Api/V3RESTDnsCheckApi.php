<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\PostV3DnsIdCheckResponse201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTDnsCheckApi extends MailjetSDK
{
    public static function postByDnsID(
        int $dns_ID,
        ?Connector $connector = null,
    ): PostV3DnsIdCheckResponse201 {
        /** @var PostV3DnsIdCheckResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/dns/{dns_ID}/check',
            path: new UriParams(['dns_ID' => $dns_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3DnsIdCheckResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
