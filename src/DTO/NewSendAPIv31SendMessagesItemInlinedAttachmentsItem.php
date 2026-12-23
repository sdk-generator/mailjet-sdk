<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewSendAPIv31SendMessagesItemInlinedAttachmentsItem extends DTO
{
    #[Required]
    public string $Base64Content;

    public string $ContentID;

    #[Required]
    public string $ContentType;

    #[Required]
    public string $Filename;
}
