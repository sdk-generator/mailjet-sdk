<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3DomainstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3DomainstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3DomainstatisticsResponse200Data $Data;

    public int $Total;
}
