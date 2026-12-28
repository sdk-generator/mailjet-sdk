<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Statcounters\Get;

use \MailjetSDK\Collections\OutputStatcountersArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputStatcountersArray $Data;

    public int $Total;
}
