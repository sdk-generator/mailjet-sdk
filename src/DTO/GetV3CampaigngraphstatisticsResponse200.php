<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaigngraphstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigngraphstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaigngraphstatisticsResponse200Data $Data;

    public int $Total;
}
