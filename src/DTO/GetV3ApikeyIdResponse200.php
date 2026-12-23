<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ApikeyIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ApikeyIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ApikeyIdResponse200Data $Data;

    public int $Total;
}
