<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactstatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactstatisticsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactstatisticsIdResponse200Data $Data;

    public int $Total;
}
