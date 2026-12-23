<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3StatcountersResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3StatcountersResponse200 extends DTO
{
    public int $Count;

    public GetV3StatcountersResponse200Data $Data;

    public int $Total;
}
