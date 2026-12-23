<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3DnsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3DnsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3DnsIdResponse200Data $Data;

    public int $Total;
}
