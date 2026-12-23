<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Domainstatistics\Get;

use \MailjetSDK\Collections\GetV3DomainstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3DomainstatisticsResponse200Data $Data;

    public int $Total;
}
