<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3CampaignoverviewQueryParams extends DTO
{
    public bool $All;

    public bool $Archived;

    public bool $Drafts;

    public int $ID;

    public string $IDType;

    public int $Limit;

    public int $Offset;

    public bool $Programmed;

    public bool $Sent;

    public string $Sort;

    public bool $Starred;

    public string $Subject;

    public bool $countOnly;
}
