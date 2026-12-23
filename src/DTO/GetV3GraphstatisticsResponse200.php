<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3GraphstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3GraphstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3GraphstatisticsResponse200Data $Data;

    public int $Total;
}
