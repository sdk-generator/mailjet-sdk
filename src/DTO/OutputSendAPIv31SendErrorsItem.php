<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class OutputSendAPIv31SendErrorsItem extends DTO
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
