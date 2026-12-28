<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Messageinformation\ByMessageID\Get;

use \MailjetSDK\Collections\OutputMessageinformationArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputMessageinformationArray $Data;

    public int $Total;
}
