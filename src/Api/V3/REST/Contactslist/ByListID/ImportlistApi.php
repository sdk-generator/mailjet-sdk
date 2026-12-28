<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Contactslist\ByListID;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\NewContactslistImportList;
use \MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Importlist\ByJobID\Get\Response200;
use \MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Importlist\Post\Response201;
use \MailjetSDK\Path\V3\REST\Contactslist\ByListID\Importlist\ByJobID;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ImportlistApi extends MailjetSDK
{
    public static function postByListID(
        int $list_ID,
        NewContactslistImportList $body,
        ?Connector $connector = null,
    ): Response201 {
        /** @var Response201 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/REST/contactslist/{list_ID}/importlist',
            path: new UriParams(['list_ID' => $list_ID]),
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

    public static function getByListIDAndJobID(
        ByJobID $path,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/contactslist/{list_ID}/importlist/{job_ID}',
            path: $path,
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
}
