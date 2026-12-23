<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3ApikeyIdPathParams extends DTO
{
    public string $APIKey;

    #[Required]
    public int $apikey_ID;
}
