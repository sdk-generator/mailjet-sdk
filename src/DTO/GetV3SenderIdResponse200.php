<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3SenderIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3SenderIdResponse200 extends DTO
{
    public int $Count;

    public GetV3SenderIdResponse200Data $Data;

    public int $Total;
}
