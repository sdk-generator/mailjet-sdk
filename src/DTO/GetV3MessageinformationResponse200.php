<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3MessageinformationResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3MessageinformationResponse200 extends DTO
{
    public int $Count;

    public GetV3MessageinformationResponse200Data $Data;

    public int $Total;
}
