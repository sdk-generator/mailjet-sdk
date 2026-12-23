<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Eventcallbackurl\Get;

use \MailjetSDK\Collections\GetV3EventcallbackurlResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3EventcallbackurlResponse200Data $Data;

    public int $Total;
}
