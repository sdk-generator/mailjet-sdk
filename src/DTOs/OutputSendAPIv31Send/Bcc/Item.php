<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\OutputSendAPIv31Send\Bcc;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[ResponseOnly]
    public string $Email;

    #[ResponseOnly]
    public string $MessageHref;

    #[ResponseOnly]
    public int $MessageID;

    #[ResponseOnly]
    public string $MessageUUID;
}
