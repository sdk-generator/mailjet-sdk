<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3SenderQueryParams extends DTO
{
    public int $DnsID;

    public string $Domain;

    public string $Email;

    public bool $IsDomainSender;

    public int $Limit;

    public string $LocalPart;

    public int $Offset;

    public bool $ShowDeleted;

    public string $Sort;

    public string $Status;

    public bool $countOnly;
}
