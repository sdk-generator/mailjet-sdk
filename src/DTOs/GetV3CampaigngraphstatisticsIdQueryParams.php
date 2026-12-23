<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3CampaigngraphstatisticsIdQueryParams extends DTO
{
    public bool $Click;

    public bool $Open;

    public string $Range;

    public bool $Spam;

    public bool $Unsub;
}
