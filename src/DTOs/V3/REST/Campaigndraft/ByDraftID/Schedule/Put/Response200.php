<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Schedule\Put;

use \MailjetSDK\Collections\PutV3CampaigndraftIdScheduleResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3CampaigndraftIdScheduleResponse200Data $Data;

    public int $Total;
}
