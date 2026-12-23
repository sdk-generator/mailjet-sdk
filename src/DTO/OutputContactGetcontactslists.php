<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OutputContactGetcontactslists extends DTO
{
    public bool $IsActive;

    public bool $IsUnsub;

    public int $ListID;

    public string $SubscribedAt;
}
