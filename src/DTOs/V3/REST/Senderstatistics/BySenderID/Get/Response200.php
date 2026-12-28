<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Senderstatistics\BySenderID\Get;

use \MailjetSDK\Collections\OutputSenderstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputSenderstatisticsArray $Data;

    public int $Total;
}
