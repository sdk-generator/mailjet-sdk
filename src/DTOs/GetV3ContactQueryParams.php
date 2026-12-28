<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3ContactQueryParams extends DTO
{
    public int $Campaign;

    public int $ContactsList;

    public bool $IsExcludedFromCampaigns;

    public string $LastActivityAt;

    public int $Limit;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
