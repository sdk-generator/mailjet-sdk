<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Eventcallbackurl\ByUrlID\Put;

use \MailjetSDK\Collections\PutV3EventcallbackurlIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3EventcallbackurlIdResponse200Data $Data;

    public int $Total;
}
