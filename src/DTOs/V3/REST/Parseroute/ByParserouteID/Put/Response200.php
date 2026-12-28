<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Parseroute\ByParserouteID\Put;

use \MailjetSDK\Collections\OutputParserouteArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputParserouteArray $Data;

    public int $Total;
}
