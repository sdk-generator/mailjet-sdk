<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaign\ByCampaignID\Put;

use \MailjetSDK\Collections\OutputCampaignArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputCampaignArray $Data;

    public int $Total;
}
