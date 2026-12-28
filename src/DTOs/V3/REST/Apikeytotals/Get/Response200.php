<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Apikeytotals\Get;

use \MailjetSDK\Collections\OutputApikeytotalsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputApikeytotalsArray $Data;

    public int $Total;
}
