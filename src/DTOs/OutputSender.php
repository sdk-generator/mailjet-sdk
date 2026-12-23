<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputSender extends DTO
{
    public string $EmailType;

    public bool $IsDefaultSender;

    public string $Name;

    public string $CreatedAt;

    public int $DNSID;

    public string $Email;

    public string $Filename;

    public int $ID;

    public string $Status;
}
