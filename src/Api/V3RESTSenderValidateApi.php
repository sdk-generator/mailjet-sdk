<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\PostV3SenderIdValidateResponse201;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTSenderValidateApi extends MailjetSDK
{
    public static function postBySenderID(
        int $sender_ID,
        ?Connector $connector = null,
    ): PostV3SenderIdValidateResponse201 {
        /** @var PostV3SenderIdValidateResponse201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/sender/{sender_ID}/validate',
            path: new UriParams(['sender_ID' => $sender_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [201 => PostV3SenderIdValidateResponse201::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
