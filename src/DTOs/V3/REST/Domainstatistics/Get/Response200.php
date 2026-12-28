<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Domainstatistics\Get;

use \MailjetSDK\Collections\OutputDomainstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputDomainstatisticsArray $Data;

    public int $Total;
}
