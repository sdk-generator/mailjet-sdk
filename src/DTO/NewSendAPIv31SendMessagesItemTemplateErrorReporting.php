<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewSendAPIv31SendMessagesItemTemplateErrorReporting extends DTO
{
    #[Required]
    public string $Email;

    public string $Name;
}
