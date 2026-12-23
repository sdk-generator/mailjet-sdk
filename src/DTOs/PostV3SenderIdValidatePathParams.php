<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostV3SenderIdValidatePathParams extends DTO
{
    #[Required]
    public int $sender_ID;

    public string $sender_email;
}
