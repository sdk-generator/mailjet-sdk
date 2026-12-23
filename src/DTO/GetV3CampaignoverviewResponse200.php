<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaignoverviewResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaignoverviewResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaignoverviewResponse200Data $Data;

    public int $Total;
}
