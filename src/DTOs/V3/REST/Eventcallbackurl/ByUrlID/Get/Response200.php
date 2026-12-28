<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Eventcallbackurl\ByUrlID\Get;

use \MailjetSDK\Collections\OutputEventcallbackurlArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputEventcallbackurlArray $Data;

    public int $Total;
}
