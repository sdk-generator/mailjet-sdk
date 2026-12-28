<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Graphstatistics\Get;

use \MailjetSDK\Collections\OutputGraphstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputGraphstatisticsArray $Data;

    public int $Total;
}
