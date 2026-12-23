<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3DnsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3DnsResponse200 extends DTO
{
    public int $Count;

    public GetV3DnsResponse200Data $Data;

    public int $Total;
}
