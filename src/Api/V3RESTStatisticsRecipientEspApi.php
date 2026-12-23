<?php
declare(strict_types=1);

namespace MailjetSDK\Api;

use \UnexpectedValueException;
use \MailjetSDK\MailjetSDK;
use \MailjetSDK\DTO\GetV3StatisticsRecipientEspResponse200;
use \MailjetSDK\Query\GetV3StatisticsRecipientEspQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3RESTStatisticsRecipientEspApi extends MailjetSDK
{
    public static function get(
        GetV3StatisticsRecipientEspQuery $query,
        ?Connector $connector = null,
    ): GetV3StatisticsRecipientEspResponse200 {
        /** @var GetV3StatisticsRecipientEspResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/REST/statistics/recipient-esp',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
            ],
            responses: [200 => GetV3StatisticsRecipientEspResponse200::class, 400 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
