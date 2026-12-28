<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewMessageSendAPIv3Send\Recipients;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $Email;

    public string $Name;

    public string $Vars;
}
