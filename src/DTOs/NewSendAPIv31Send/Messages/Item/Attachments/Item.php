<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\Attachments;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $Base64Content;

    #[Required]
    public string $ContentType;

    #[Required]
    public string $Filename;
}
