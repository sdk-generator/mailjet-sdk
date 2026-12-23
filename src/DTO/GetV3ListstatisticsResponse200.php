<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ListstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ListstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3ListstatisticsResponse200Data $Data;

    public int $Total;
}
