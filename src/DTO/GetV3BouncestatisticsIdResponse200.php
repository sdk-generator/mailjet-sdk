<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3BouncestatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3BouncestatisticsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3BouncestatisticsIdResponse200Data $Data;

    public int $Total;
}
