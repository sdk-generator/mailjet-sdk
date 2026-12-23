<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\{GetV3ContactslistsignupIdResponse200, GetV3ContactslistsignupResponse200};
use \MailjetSDK\Query\GetV3ContactslistsignupQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3RESTContactslistsignupApi extends MailjetSDK
{
    public static function get(
        ?GetV3ContactslistsignupQuery $query = null,
        ?Connector $connector = null,
    ): GetV3ContactslistsignupResponse200 {
        /** @var GetV3ContactslistsignupResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslistsignup',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactslistsignupResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getBySignuprequestID(
        int $signuprequest_ID,
        ?Connector $connector = null,
    ): GetV3ContactslistsignupIdResponse200 {
        /** @var GetV3ContactslistsignupIdResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslistsignup/{signuprequest_ID}',
            path: new UriParams(['signuprequest_ID' => $signuprequest_ID]),
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3ContactslistsignupIdResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
