<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaignstatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaignstatisticsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaignstatisticsIdResponse200Data $Data;

    public int $Total;
}
