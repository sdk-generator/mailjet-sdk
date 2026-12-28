<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GetV3MetasenderIdPathParams extends DTO
{
    #[Required]
    public int $metasender_ID;

    public string $metasender_email;
}
