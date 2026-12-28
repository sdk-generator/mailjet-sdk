<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Messagehistory\ByMessageID\Get;

use \MailjetSDK\Collections\OutputMessagehistoryArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputMessagehistoryArray $Data;

    public int $Total;
}
