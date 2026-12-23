<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaigndraftIdStatusResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigndraftIdStatusResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaigndraftIdStatusResponse200Data $Data;

    public int $Total;
}
