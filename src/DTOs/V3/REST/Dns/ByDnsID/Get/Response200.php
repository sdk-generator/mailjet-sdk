<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Dns\ByDnsID\Get;

use \MailjetSDK\Collections\OutputDnsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputDnsArray $Data;

    public int $Total;
}
