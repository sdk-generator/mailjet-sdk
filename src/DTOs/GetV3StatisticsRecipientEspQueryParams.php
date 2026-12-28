<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3StatisticsRecipientEspQueryParams extends DTO
{
    public int $CampaignID;

    public int $ESP_Name;

    public int $Limit;

    public int $Offset;

    public string $Sort;

    public bool $countOnly;
}
