<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ToplinkclickedResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ToplinkclickedResponse200 extends DTO
{
    public int $Count;

    public GetV3ToplinkclickedResponse200Data $Data;

    public int $Total;
}
