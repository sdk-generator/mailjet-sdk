<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3EventcallbackurlResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3EventcallbackurlResponse200 extends DTO
{
    public int $Count;

    public GetV3EventcallbackurlResponse200Data $Data;

    public int $Total;
}
