<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Parseroute\ByParserouteID\Put;

use \MailjetSDK\Collections\PutV3ParserouteIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3ParserouteIdResponse200Data $Data;

    public int $Total;
}
