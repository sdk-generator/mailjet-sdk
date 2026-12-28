<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PutV3SenderIdPathParams extends DTO
{
    #[Required]
    public int $sender_ID;

    public string $sender_email;
}
