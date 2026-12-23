<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class OutputSendAPIv31SendBccItem extends DTO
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
