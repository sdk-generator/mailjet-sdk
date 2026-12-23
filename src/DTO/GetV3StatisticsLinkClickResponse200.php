<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3StatisticsLinkClickResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3StatisticsLinkClickResponse200 extends DTO
{
    public int $Count;

    public GetV3StatisticsLinkClickResponse200Data $Data;

    public int $Total;
}
