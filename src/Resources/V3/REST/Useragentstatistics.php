<?php

declare(strict_types=1);

namespace MailjetSDK\Resources\V3\REST;

final class Useragentstatistics extends \MailjetSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/REST/useragentstatistics',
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
        'responseType' => '\\MailjetSDK\\Responses\\V3\\REST\\Useragentstatistics\\Get',
    ];

    /**
     * User Agent Statistics
     *
     * Retrieve a list of open or click statistics, grouped by web browser or email client.
     *
     * > Note: If no query parameters are used, will return stats with `FromTS` equal to the current day at 00:00 UTC.
     *
     */
    public function get(?\MailjetSDK\Params\Query\V3\REST\Useragentstatistics\Get $query = null): \MailjetSDK\Responses\V3\REST\Useragentstatistics\Get
    {
        /** @var \MailjetSDK\Responses\V3\REST\Useragentstatistics\Get $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
