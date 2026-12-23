<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3SenderResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3SenderResponse200 extends DTO
{
    public int $Count;

    public GetV3SenderResponse200Data $Data;

    public int $Total;
}
