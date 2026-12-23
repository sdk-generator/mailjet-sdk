<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3SenderstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3SenderstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3SenderstatisticsResponse200Data $Data;

    public int $Total;
}
