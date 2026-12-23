<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3DnsIdCheckResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3DnsIdCheckResponse201 extends DTO
{
    public int $Count;

    public PostV3DnsIdCheckResponse201Data $Data;

    public int $Total;
}
