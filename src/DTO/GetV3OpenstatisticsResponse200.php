<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3OpenstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3OpenstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3OpenstatisticsResponse200Data $Data;

    public int $Total;
}
