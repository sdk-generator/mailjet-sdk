<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaign\ByCampaignID\Put;

use \MailjetSDK\Collections\PutV3CampaignIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3CampaignIdResponse200Data $Data;

    public int $Total;
}
