<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\OutputSendAPIv31Send\Errors;

use \stdClass;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[ResponseOnly]
    public string $ErrorCode;

    #[ResponseOnly]
    public string $ErrorIdentifier;

    #[ResponseOnly]
    public string $ErrorMessage;

    #[ResponseOnly]
    public stdClass $ErrorRelatedTo;

    #[ResponseOnly]
    public int $StatusCode;
}
