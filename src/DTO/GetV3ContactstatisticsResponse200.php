<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactstatisticsResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactstatisticsResponse200Data $Data;

    public int $Total;
}
