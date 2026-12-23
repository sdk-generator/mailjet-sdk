<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ApikeyResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ApikeyResponse200 extends DTO
{
    public int $Count;

    public GetV3ApikeyResponse200Data $Data;

    public int $Total;
}
