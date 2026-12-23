<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ApikeytotalsResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ApikeytotalsResponse200 extends DTO
{
    public int $Count;

    public GetV3ApikeytotalsResponse200Data $Data;

    public int $Total;
}
