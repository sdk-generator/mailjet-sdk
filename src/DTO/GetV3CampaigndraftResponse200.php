<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaigndraftResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigndraftResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaigndraftResponse200Data $Data;

    public int $Total;
}
