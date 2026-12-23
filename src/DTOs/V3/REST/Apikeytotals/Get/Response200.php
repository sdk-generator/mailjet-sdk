<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Apikeytotals\Get;

use \MailjetSDK\Collections\GetV3ApikeytotalsResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ApikeytotalsResponse200Data $Data;

    public int $Total;
}
