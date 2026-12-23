<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaignoverview\ByID\Get;

use \MailjetSDK\Collections\GetV3CampaignoverviewIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3CampaignoverviewIdResponse200Data $Data;

    public int $Total;
}
