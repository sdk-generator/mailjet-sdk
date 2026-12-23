<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewMessageSendAPIv3Send\InlineAttachments;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $Content;

    #[Wire('Content-type'), Required]
    public string $ContentType;

    #[Required]
    public string $Filename;
}
