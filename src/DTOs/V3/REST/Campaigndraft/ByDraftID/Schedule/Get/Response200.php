<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Schedule\Get;

use \MailjetSDK\Collections\GetV3CampaigndraftIdScheduleResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3CampaigndraftIdScheduleResponse200Data $Data;

    public int $Total;
}
