<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigngraphstatistics\Get;

use \MailjetSDK\Collections\GetV3CampaigngraphstatisticsResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3CampaigngraphstatisticsResponse200Data $Data;

    public int $Total;
}
