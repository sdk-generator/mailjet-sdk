<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Clickstatistics\Get;

use \MailjetSDK\Collections\OutputClickstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputClickstatisticsArray $Data;

    public int $Total;
}
