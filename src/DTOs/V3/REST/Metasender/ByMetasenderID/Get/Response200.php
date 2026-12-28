<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Metasender\ByMetasenderID\Get;

use \MailjetSDK\Collections\OutputMetasenderArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputMetasenderArray $Data;

    public int $Total;
}
