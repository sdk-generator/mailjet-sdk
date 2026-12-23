<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ApikeyIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ApikeyIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ApikeyIdResponse200Data $Data;

    public int $Total;
}
