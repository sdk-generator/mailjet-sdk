<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \stdClass;
use \MailjetSDK\Collections\NewSendAPIv31SendMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewSendAPIv31Send extends DTO
{
    public bool $AdvanceErrorHandling;

    public stdClass $Globals;

    #[Required]
    public NewSendAPIv31SendMessages $Messages;

    public bool $SandboxMode;
}
