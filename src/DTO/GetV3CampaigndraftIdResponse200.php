<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3CampaigndraftIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3CampaigndraftIdResponse200 extends DTO
{
    public int $Count;

    public GetV3CampaigndraftIdResponse200Data $Data;

    public int $Total;
}
