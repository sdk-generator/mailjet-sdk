<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Bouncestatistics\ByMessageID\Get;

use \MailjetSDK\Collections\OutputBouncestatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputBouncestatisticsArray $Data;

    public int $Total;
}
