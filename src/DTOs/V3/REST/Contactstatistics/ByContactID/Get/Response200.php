<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactstatistics\ByContactID\Get;

use \MailjetSDK\Collections\GetV3ContactstatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ContactstatisticsIdResponse200Data $Data;

    public int $Total;
}
