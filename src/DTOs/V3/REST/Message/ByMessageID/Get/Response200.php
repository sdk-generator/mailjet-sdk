<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Message\ByMessageID\Get;

use \MailjetSDK\Collections\GetV3MessageIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3MessageIdResponse200Data $Data;

    public int $Total;
}
