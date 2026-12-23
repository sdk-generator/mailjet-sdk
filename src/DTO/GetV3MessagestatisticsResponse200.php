<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3MessagestatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3MessagestatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3MessagestatisticsResponse200Data $Data;

    public int $Total;
}
