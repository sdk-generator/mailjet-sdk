<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Liststatistics\ByListID\Get;

use \MailjetSDK\Collections\GetV3ListstatisticsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ListstatisticsIdResponse200Data $Data;

    public int $Total;
}
