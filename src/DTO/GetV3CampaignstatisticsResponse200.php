<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaignstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaignstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaignstatisticsResponse200Data $Data;

    public int $Total;
}
