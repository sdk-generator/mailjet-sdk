<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3SenderIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3SenderIdResponse200 extends DTO
{
    public int $Count;

    public PutV3SenderIdResponse200Data $Data;

    public int $Total;
}
