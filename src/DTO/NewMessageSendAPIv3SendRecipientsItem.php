<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewMessageSendAPIv3SendRecipientsItem extends DTO
{
    #[Required]
    public string $Email;

    public string $Name;

    public string $Vars;
}
