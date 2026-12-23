<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3CampaignIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3CampaignIdResponse200 extends DTO
{
    public int $Count;

    public PutV3CampaignIdResponse200Data $Data;

    public int $Total;
}
