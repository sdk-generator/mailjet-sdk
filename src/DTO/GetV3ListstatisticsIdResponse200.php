<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ListstatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ListstatisticsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ListstatisticsIdResponse200Data $Data;

    public int $Total;
}
