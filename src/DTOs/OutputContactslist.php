<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputContactslist extends DTO
{
    public bool $IsDeleted;

    public string $Name;

    public string $Address;

    public string $CreatedAt;

    public int $ID;

    public int $SubscriberCount;
}
