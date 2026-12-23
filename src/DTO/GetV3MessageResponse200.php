<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3MessageResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3MessageResponse200 extends DTO
{
    public int $Count;

    public GetV3MessageResponse200Data $Data;

    public int $Total;
}
