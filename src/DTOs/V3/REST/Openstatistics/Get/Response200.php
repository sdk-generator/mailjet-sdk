<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Openstatistics\Get;

use \MailjetSDK\Collections\OutputOpenstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputOpenstatisticsArray $Data;

    public int $Total;
}
