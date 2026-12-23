<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3UseragentstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3UseragentstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3UseragentstatisticsResponse200Data $Data;

    public int $Total;
}
