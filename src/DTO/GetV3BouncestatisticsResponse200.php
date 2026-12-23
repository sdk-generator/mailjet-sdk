<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3BouncestatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3BouncestatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3BouncestatisticsResponse200Data $Data;

    public int $Total;
}
