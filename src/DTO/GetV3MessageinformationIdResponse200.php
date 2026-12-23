<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3MessageinformationIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3MessageinformationIdResponse200 extends DTO
{
    public int $Count;

    public GetV3MessageinformationIdResponse200Data $Data;

    public int $Total;
}
