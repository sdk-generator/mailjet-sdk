<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Message\Get;

use \MailjetSDK\Collections\OutputMessageArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputMessageArray $Data;

    public int $Total;
}
