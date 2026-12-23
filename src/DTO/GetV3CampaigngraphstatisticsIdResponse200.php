<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaigngraphstatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigngraphstatisticsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaigngraphstatisticsIdResponse200Data $Data;

    public int $Total;
}
