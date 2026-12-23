<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaigndraftIdDetailcontentResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigndraftIdDetailcontentResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaigndraftIdDetailcontentResponse200Data $Data;

    public int $Total;
}
