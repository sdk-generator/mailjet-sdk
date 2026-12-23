<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PutV3EventcallbackurlIdPathParams extends DTO
{
    #[Required]
    public int $url_ID;
}
