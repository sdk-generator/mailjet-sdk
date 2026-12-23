<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ListrecipientstatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ListrecipientstatisticsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ListrecipientstatisticsIdResponse200Data $Data;

    public int $Total;
}
