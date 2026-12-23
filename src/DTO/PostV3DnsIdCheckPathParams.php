<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostV3DnsIdCheckPathParams extends DTO
{
    #[Required]
    public int $dns_ID;

    public string $dns_domain;
}
