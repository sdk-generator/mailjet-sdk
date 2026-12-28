<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Parseroute\Post;

use \MailjetSDK\Collections\OutputParserouteArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputParserouteArray $Data;

    public int $Total;
}
