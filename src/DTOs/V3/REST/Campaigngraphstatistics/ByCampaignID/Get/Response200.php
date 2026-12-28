<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigngraphstatistics\ByCampaignID\Get;

use \MailjetSDK\Collections\OutputCampaigngraphstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputCampaigngraphstatisticsArray $Data;

    public int $Total;
}
