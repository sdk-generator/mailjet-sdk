<?php
declare(strict_types=1);

namespace MailjetSDK\Api\V3\REST\Statistics;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTOs\V3\REST\Statistics\RecipientEsp\Get\Response200;
use \MailjetSDK\Query\V3\REST\Statistics\RecipientEsp\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RecipientEspApi extends MailjetSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/statistics/recipient-esp',
            query: $query,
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
