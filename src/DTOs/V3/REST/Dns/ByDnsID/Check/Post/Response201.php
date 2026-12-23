<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Dns\ByDnsID\Check\Post;

use \MailjetSDK\Collections\PostV3DnsIdCheckResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3DnsIdCheckResponse201Data $Data;

    public int $Total;
}
