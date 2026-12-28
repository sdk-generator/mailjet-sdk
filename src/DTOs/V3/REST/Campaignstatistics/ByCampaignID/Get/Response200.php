<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaignstatistics\ByCampaignID\Get;

use \MailjetSDK\Collections\OutputCampaignstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputCampaignstatisticsArray $Data;

    public int $Total;
}
