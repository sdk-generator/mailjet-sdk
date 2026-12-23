<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3CampaigndraftIdScheduleResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3CampaigndraftIdScheduleResponse200 extends DTO
{
    public int $Count;

    public PutV3CampaigndraftIdScheduleResponse200Data $Data;

    public int $Total;
}
