<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3MessageIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3MessageIdResponse200 extends DTO
{
    public int $Count;

    public GetV3MessageIdResponse200Data $Data;

    public int $Total;
}
