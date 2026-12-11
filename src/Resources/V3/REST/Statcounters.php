<?php

declare(strict_types=1);

namespace MailjetSDK\Resources\V3\REST;

final class Statcounters extends \MailjetSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/REST/statcounters',
        'security' => [
            [
                'basicAuth' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            401 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            403 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            404 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            429 => [
                'type' => null,
                'schemaNullable' => false,
            ],
            500 => [
                'type' => null,
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\MailjetSDK\\Responses\\V3\\REST\\Statcounters\\Get',
    ];

    /**
     * Stat Counters List
     *
     * Get aggregated statistics for a specific campaign, list, API Key or sender email address. Both message-based and event-based stats can be retrieved.
     *
     */
    public function get(?\MailjetSDK\Params\Query\V3\REST\Statcounters\Get $query = null): \MailjetSDK\Responses\V3\REST\Statcounters\Get
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MailjetSDK\Responses\V3\REST\Statcounters\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
