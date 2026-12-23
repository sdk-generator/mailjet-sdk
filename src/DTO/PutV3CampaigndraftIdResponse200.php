<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3CampaigndraftIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3CampaigndraftIdResponse200 extends DTO
{
    public int $Count;

    public PutV3CampaigndraftIdResponse200Data $Data;

    public int $Total;
}
