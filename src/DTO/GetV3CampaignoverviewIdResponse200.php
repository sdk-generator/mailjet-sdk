<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaignoverviewIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaignoverviewIdResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaignoverviewIdResponse200Data $Data;

    public int $Total;
}
