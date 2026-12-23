<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ListrecipientQueryParams extends DTO
{
    public bool $Active;

    public bool $Blocked;

    public int $Contact;

    public string $ContactEmail;

    public int $ContactsList;

    public bool $IgnoreDeleted;

    public bool $IsExcludedFromCampaigns;

    public string $LastActivityAt;

    public int $Limit;

    public string $ListName;

    public int $Offset;

    public bool $Opened;

    public string $Sort;

    public bool $Unsub;

    public bool $countOnly;
}
