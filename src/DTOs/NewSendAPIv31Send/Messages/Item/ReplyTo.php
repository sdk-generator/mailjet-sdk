<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReplyTo extends DTO
{
    #[Required]
    public string $Email;

    public string $Name;
}
