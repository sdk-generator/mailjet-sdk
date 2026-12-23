<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class NewMessageSendAPIv3SendInlineAttachmentsItem extends DTO
{
    #[Required]
    public string $Content;

    #[Wire('Content-type'), Required]
    public string $ContentType;

    #[Required]
    public string $Filename;
}
