<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\Collections\OutputSendAPIv31Send\{Bcc, Cc, Errors, To};
use \SDKRuntime\Models\DTO;

final class OutputSendAPIv31Send extends DTO
{
    public Bcc $Bcc;

    public Cc $Cc;

    public string $CustomID;

    public Errors $Errors;

    public string $Status;

    public To $To;
}
