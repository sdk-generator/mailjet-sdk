<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Messagestatistics\ByMessageID\Get;

use \MailjetSDK\Collections\OutputMessagestatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputMessagestatisticsArray $Data;

    public int $Total;
}
