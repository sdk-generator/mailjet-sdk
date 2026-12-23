<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\{
    OutputSendAPIv31SendBcc, OutputSendAPIv31SendCc, OutputSendAPIv31SendErrors, OutputSendAPIv31SendTo
};
use \SDKRuntime\Models\DTO;

final class OutputSendAPIv31Send extends DTO
{
    public OutputSendAPIv31SendBcc $Bcc;

    public OutputSendAPIv31SendCc $Cc;

    public string $CustomID;

    public OutputSendAPIv31SendErrors $Errors;

    public string $Status;

    public OutputSendAPIv31SendTo $To;
}
