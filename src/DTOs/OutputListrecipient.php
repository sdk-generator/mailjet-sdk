<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputListrecipient extends DTO
{
    public bool $IsUnsubscribed;

    public int $ContactID;

    public int $ID;

    public bool $IsActive;

    public int $ListID;

    public string $ListName;

    public string $SubscribedAt;

    public string $UnsubscribedAt;
}
