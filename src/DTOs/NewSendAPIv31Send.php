<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \MailjetSDK\Collections\NewSendAPIv31Send\Messages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewSendAPIv31Send extends DTO
{
    public bool $AdvanceErrorHandling;

    public stdClass $Globals;

    #[Required]
    public Messages $Messages;

    public bool $SandboxMode;
}
