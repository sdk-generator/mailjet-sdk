<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaigndraftIdScheduleResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigndraftIdScheduleResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaigndraftIdScheduleResponse200Data $Data;

    public int $Total;
}
